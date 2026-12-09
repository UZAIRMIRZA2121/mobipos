; MobiPOS installer (Inno Setup 6). Built by tools\offline\build-offline.ps1,
; which first creates dist\MobiPOS. Installs per user (no admin rights needed),
; so the app can write its database next to itself.
;
; User data (app\.env, app\database\database.sqlite, app\storage\...) is created at
; runtime, not by this installer, so updates and uninstall leave it in place.

#ifndef AppVersion
  #define AppVersion "1.0"
#endif

[Setup]
AppId={{6F3C2B9E-4A7D-4C1B-9E55-3D7A1C0B5E21}
AppName=MobiPOS
AppVersion={#AppVersion}
AppPublisher=MobiPOS
DefaultDirName={autopf}\MobiPOS
DisableProgramGroupPage=yes
PrivilegesRequired=lowest
OutputDir=..\..\dist
OutputBaseFilename=MobiPOS-Setup
SetupIconFile=..\..\dist\mobipos.ico
UninstallDisplayIcon={app}\MobiPOS.exe
Compression=lzma2/max
SolidCompression=yes
WizardStyle=modern
CloseApplications=no

[Tasks]
Name: "desktopicon"; Description: "{cm:CreateDesktopIcon}"; GroupDescription: "{cm:AdditionalIcons}"

[Files]
Source: "..\..\dist\MobiPOS\*"; DestDir: "{app}"; Flags: ignoreversion recursesubdirs createallsubdirs

[Icons]
Name: "{autoprograms}\MobiPOS"; Filename: "{app}\MobiPOS.exe"
Name: "{autodesktop}\MobiPOS"; Filename: "{app}\MobiPOS.exe"; Tasks: desktopicon

[Run]
Filename: "{app}\MobiPOS.exe"; Description: "{cm:LaunchProgram,MobiPOS}"; Flags: nowait postinstall skipifsilent

[UninstallRun]
Filename: "{app}\MobiPOS.exe"; Parameters: "--stop"; Flags: runhidden waituntilterminated; RunOnceId: "StopServer"

[Code]
function PrepareToInstall(var NeedsRestart: Boolean): String;
var
  ResultCode: Integer;
begin
  // Stop a running MobiPOS server so its files can be replaced during an update.
  if FileExists(ExpandConstant('{app}\MobiPOS.exe')) then
    Exec(ExpandConstant('{app}\MobiPOS.exe'), '--stop', '', SW_HIDE, ewWaitUntilTerminated, ResultCode);
  Result := '';
end;
