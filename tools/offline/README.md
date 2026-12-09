# MobiPOS — Offline build & licensing

Ship MobiPOS to a client PC with **no XAMPP, no MySQL, no PHP install** needed.
The whole app runs from one folder: portable PHP + SQLite (one database file) +
a small `MobiPOS.exe` launcher. Each copy is locked to one computer with a
license key only you can create, so a client cannot resell or re-install it
elsewhere.

---

## One-time setup on YOUR PC

1. Make your signing key (keeps the **private** key on your PC only, writes the
   **public** key into the app):

   ```powershell
   php tools\license\keygen.php init
   ```

   Back up `%USERPROFILE%\.mobipos-license\private.key`. **If you lose it you can
   no longer make keys for copies already built with its public key.** Never give
   this file (or the `tools\license` folder) to anyone.

2. (Optional, for a real installer) Install **Inno Setup 6**. Without it you still
   get the portable ZIP.

---

## Build the package

```powershell
powershell -ExecutionPolicy Bypass -File tools\offline\build-offline.ps1
```

Pass `-PhpDir <folder>` if your PHP is not at `C:\xampp\php`.

Output in `dist\`:

| File | What it is |
|------|-----------|
| `MobiPOS\` | ready-to-run folder (`MobiPOS.exe` + `php\` + `app\`) |
| `MobiPOS-Portable.zip` | the same folder zipped — client unzips and runs `MobiPOS.exe` |
| `MobiPOS-Setup.exe` | installer (only if Inno Setup 6 is installed) |

The build strips comments from the app code, drops dev packages, and hard-wires
the license check **on** (it cannot be turned off from `.env`).

---

## Install on the CLIENT PC

1. Run `MobiPOS-Setup.exe` (or unzip `MobiPOS-Portable.zip` and run `MobiPOS.exe`).
2. First start takes about a minute (it sets up the database). A desktop shortcut
   is created.
3. The **Activate** screen shows a **Machine ID**. The client sends it to you on
   WhatsApp.

## Give the client a license key

On your PC:

```powershell
php tools\license\keygen.php issue <MACHINE-ID> "Client / shop name"
```

Add an expiry date for a rental/subscription (lifetime if left out):

```powershell
php tools\license\keygen.php issue <MACHINE-ID> "Ali Mobiles" 2027-12-31
```

Send the printed key to the client. They paste it into the Activate screen — done.
The key works **only** on that computer; on any other PC it says "belongs to a
different computer". Time-limited keys also refuse a backdated system clock.

---

## Where the client's data lives

Everything is inside the install folder, so it survives updates and uninstall:

- `app\database\database.sqlite` — the whole database (back this up)
- `app\storage\` — uploads, logs, license key, sessions
- `app\.env` — generated on first run

**Backups:** inside the app, *Settings → Backup* exports a `.sql` file you can
restore on the same or a new install (Login → Restore Backup).

## Updating a client

Build a new version and give them the new `MobiPOS-Setup.exe` (or ZIP, replacing
the `app`, `php` and `MobiPOS.exe` but keeping their `app\database`, `app\storage`
and `app\.env`). On next launch it re-runs migrations automatically. Their license
and data stay as they are.
