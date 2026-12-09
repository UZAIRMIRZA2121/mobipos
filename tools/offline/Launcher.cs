// MobiPOS offline launcher (MobiPOS.exe).
// Compiled by tools/offline/build-offline.ps1 with the C# compiler that ships with Windows.
//
// Folder layout next to MobiPOS.exe:
//   php\   portable PHP (no XAMPP needed)
//   app\   the Laravel app, database in app\database\database.sqlite
//
// On start it: prepares .env / the SQLite file / migrations on first run or after an
// update, starts PHP's built-in web server hidden on 127.0.0.1:8787, opens the app in a
// Chrome or Edge app window, and stops the server when that window is closed.
// "MobiPOS.exe --stop" stops a running server (used by the installer).

using System;
using System.Diagnostics;
using System.IO;
using System.Net;
using System.Threading;
using System.Windows.Forms;

static class Launcher
{
    const int Port = 8787;
    static readonly string Url = "http://127.0.0.1:" + Port;

    static string BaseDir, PhpExe, AppDir, LogFile;

    [STAThread]
    static int Main(string[] args)
    {
        BaseDir = AppDomain.CurrentDomain.BaseDirectory.TrimEnd('\\');
        PhpExe = Path.Combine(BaseDir, @"php\php.exe");
        AppDir = Path.Combine(BaseDir, "app");
        LogFile = Path.Combine(AppDir, @"storage\logs\launcher.log");

        if (args.Length > 0 && args[0] == "--stop")
        {
            StopServers();
            return 0;
        }

        try
        {
            if (!File.Exists(PhpExe) || !Directory.Exists(AppDir))
                throw new Exception("MobiPOS files are missing. Please reinstall MobiPOS.");

            Process server = null;
            using (var mutex = new Mutex(false, "MobiPOS-Launcher"))
            {
                mutex.WaitOne(TimeSpan.FromMinutes(3));
                try
                {
                    if (!ServerUp())
                    {
                        Setup();
                        server = StartServer();
                        WaitForServer(server);
                    }
                }
                finally { mutex.ReleaseMutex(); }
            }

            Process window = OpenWindow();

            // Stop the server we started once its window is closed. A browser process that
            // exits at once only handed the window to an already open browser, so keep serving.
            if (server != null && window != null)
            {
                var started = DateTime.Now;
                window.WaitForExit();
                if ((DateTime.Now - started).TotalSeconds > 5)
                    StopServers();
            }
            return 0;
        }
        catch (Exception e)
        {
            Log("ERROR: " + e);
            MessageBox.Show(e.Message + "\n\nDetails: " + LogFile, "MobiPOS", MessageBoxButtons.OK, MessageBoxIcon.Error);
            return 1;
        }
    }

    // ---------------------------------------------------------------- first run / update

    static void Setup()
    {
        Directory.CreateDirectory(Path.GetDirectoryName(LogFile));

        string env = Path.Combine(AppDir, ".env");
        if (!File.Exists(env))
            File.Copy(Path.Combine(AppDir, ".env.offline"), env);
        if (System.Text.RegularExpressions.Regex.IsMatch(File.ReadAllText(env), @"(?m)^APP_KEY=\s*$"))
            Artisan("key:generate --force");

        string db = Path.Combine(AppDir, @"database\database.sqlite");
        if (!File.Exists(db))
            File.WriteAllBytes(db, new byte[0]);

        // Re-run migrations and caches after an update, or when the folder was moved.
        string versionFile = Path.Combine(AppDir, "VERSION");
        string version = (File.Exists(versionFile) ? File.ReadAllText(versionFile).Trim() : "dev") + "|" + BaseDir.ToLowerInvariant();
        string marker = Path.Combine(AppDir, @"storage\app\installed_version");
        string installed = File.Exists(marker) ? File.ReadAllText(marker).Trim() : "";

        if (installed != version)
        {
            Form splash = ShowSplash();
            try
            {
                Artisan("optimize:clear");
                Artisan("migrate --force");
                if (!Directory.Exists(Path.Combine(AppDir, @"public\storage")))
                    Artisan("storage:link");
                Artisan("optimize");
            }
            finally { if (splash != null) splash.Invoke(new Action(splash.Close)); }
            File.WriteAllText(marker, version);

            // Portable (zip) copy: give the user a desktop shortcut. The installer makes its own.
            if (installed == "" && !File.Exists(Path.Combine(BaseDir, "unins000.exe")))
                CreateDesktopShortcut();
        }
    }

    // "Please wait" window during first start / after an update (setup can take ~1 minute).
    static Form ShowSplash()
    {
        Form form = null;
        var ready = new ManualResetEvent(false);
        var thread = new Thread(() =>
        {
            form = new Form
            {
                Text = "MobiPOS",
                FormBorderStyle = FormBorderStyle.FixedDialog,
                StartPosition = FormStartPosition.CenterScreen,
                ControlBox = false,
                Width = 440,
                Height = 150,
                TopMost = true,
            };
            form.Controls.Add(new Label
            {
                Text = "MobiPOS is getting ready...\n\nThis takes about a minute the first time.\nPlease wait.",
                Dock = DockStyle.Fill,
                TextAlign = System.Drawing.ContentAlignment.MiddleCenter,
                Font = new System.Drawing.Font("Segoe UI", 10),
            });
            form.Shown += (s, e) => ready.Set();
            Application.Run(form);
        });
        thread.SetApartmentState(ApartmentState.STA);
        thread.IsBackground = true;
        thread.Start();
        ready.WaitOne(TimeSpan.FromSeconds(5));
        return form;
    }

    static void Artisan(string arguments)
    {
        var psi = PhpStartInfo("artisan " + arguments + " --no-interaction", AppDir);
        psi.RedirectStandardOutput = true;
        psi.RedirectStandardError = true;

        using (var p = Process.Start(psi))
        {
            var errors = p.StandardError.ReadToEndAsync();
            string output = p.StandardOutput.ReadToEnd() + errors.Result;
            p.WaitForExit();
            Log("artisan " + arguments + " -> " + p.ExitCode + "\n" + output.Trim());
            if (p.ExitCode != 0)
                throw new Exception("MobiPOS setup failed while running: " + arguments);
        }
    }

    // ---------------------------------------------------------------- web server

    static Process StartServer()
    {
        string router = Path.Combine(AppDir, @"vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php");
        var psi = PhpStartInfo("-S 127.0.0.1:" + Port + " \"" + router + "\"", Path.Combine(AppDir, "public"));
        Log("Starting server on " + Url);
        return Process.Start(psi);
    }

    static ProcessStartInfo PhpStartInfo(string arguments, string workingDir)
    {
        var psi = new ProcessStartInfo(PhpExe, arguments)
        {
            WorkingDirectory = workingDir,
            UseShellExecute = false,
            CreateNoWindow = true,
            WindowStyle = ProcessWindowStyle.Hidden,
        };
        // Use our own php.ini only, never one from another PHP on this PC.
        psi.EnvironmentVariables["PHPRC"] = Path.GetDirectoryName(PhpExe);
        psi.EnvironmentVariables["PHP_INI_SCAN_DIR"] = "";
        return psi;
    }

    static void WaitForServer(Process server)
    {
        for (int i = 0; i < 60; i++)
        {
            if (ServerUp()) return;
            if (server.HasExited)
                throw new Exception("The MobiPOS server could not start. Is another program using port " + Port + "?");
            Thread.Sleep(250);
        }
        throw new Exception("The MobiPOS server did not start in time.");
    }

    static bool ServerUp()
    {
        try
        {
            var req = (HttpWebRequest)WebRequest.Create(Url + "/up");
            req.Timeout = 1500;
            req.AllowAutoRedirect = false;
            req.Proxy = null;
            using (req.GetResponse()) return true;
        }
        catch (WebException e)
        {
            return e.Response != null; // any HTTP answer means the server is up
        }
        catch { return false; }
    }

    static void StopServers()
    {
        foreach (var p in Process.GetProcessesByName("php"))
        {
            try
            {
                if (string.Equals(p.MainModule.FileName, PhpExe, StringComparison.OrdinalIgnoreCase))
                {
                    p.Kill();
                    p.WaitForExit(3000);
                }
            }
            catch { }
        }
    }

    // ---------------------------------------------------------------- window

    static Process OpenWindow()
    {
        string local = Environment.GetEnvironmentVariable("LOCALAPPDATA") ?? "";
        string pf = Environment.GetEnvironmentVariable("ProgramFiles") ?? "";
        string pf86 = Environment.GetEnvironmentVariable("ProgramFiles(x86)") ?? "";

        string[] browsers =
        {
            Path.Combine(pf, @"Google\Chrome\Application\chrome.exe"),
            Path.Combine(pf86, @"Google\Chrome\Application\chrome.exe"),
            Path.Combine(local, @"Google\Chrome\Application\chrome.exe"),
            Path.Combine(pf86, @"Microsoft\Edge\Application\msedge.exe"),
            Path.Combine(pf, @"Microsoft\Edge\Application\msedge.exe"),
        };

        // Own browser profile, so the window is a separate app and we know when it closes.
        string profile = Path.Combine(AppDir, @"storage\browser-profile");

        foreach (var browser in browsers)
        {
            if (!File.Exists(browser)) continue;
            string args = "--app=" + Url + " --user-data-dir=\"" + profile + "\" --no-first-run --no-default-browser-check --start-maximized";
            return Process.Start(new ProcessStartInfo(browser, args) { UseShellExecute = false });
        }

        Process.Start(Url); // no Chrome / Edge: default browser
        return null;
    }

    static void CreateDesktopShortcut()
    {
        try
        {
            string desktop = Environment.GetFolderPath(Environment.SpecialFolder.DesktopDirectory);
            Type shellType = Type.GetTypeFromProgID("WScript.Shell");
            object shell = Activator.CreateInstance(shellType);
            object link = shellType.InvokeMember("CreateShortcut", System.Reflection.BindingFlags.InvokeMethod, null, shell, new object[] { Path.Combine(desktop, "MobiPOS.lnk") });
            Type linkType = link.GetType();
            string exe = Path.Combine(BaseDir, "MobiPOS.exe");
            linkType.InvokeMember("TargetPath", System.Reflection.BindingFlags.SetProperty, null, link, new object[] { exe });
            linkType.InvokeMember("WorkingDirectory", System.Reflection.BindingFlags.SetProperty, null, link, new object[] { BaseDir });
            linkType.InvokeMember("IconLocation", System.Reflection.BindingFlags.SetProperty, null, link, new object[] { exe + ",0" });
            linkType.InvokeMember("Save", System.Reflection.BindingFlags.InvokeMethod, null, link, null);
        }
        catch (Exception e) { Log("Shortcut not created: " + e.Message); }
    }

    static void Log(string message)
    {
        try
        {
            Directory.CreateDirectory(Path.GetDirectoryName(LogFile));
            File.AppendAllText(LogFile, "[" + DateTime.Now.ToString("yyyy-MM-dd HH:mm:ss") + "] " + message + Environment.NewLine);
        }
        catch { }
    }
}
