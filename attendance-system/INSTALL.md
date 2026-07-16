# INSTALLATION GUIDE — QRAttend

Step-by-step setup for **XAMPP** (Windows/macOS/Linux). The exact same steps work with **WAMP/LAMP** — just replace paths.

---

## Prerequisites

- **XAMPP 8.x** (PHP 8+, MySQL/MariaDB, Apache) — download: <https://www.apachefriends.org>
- A modern browser (Chrome / Edge / Firefox / Safari).
- A webcam or phone camera for the QR scanner.

---

## Step 1 — Extract the project

Unzip the delivered folder into your XAMPP web-root:

| OS       | Path                                                     |
|----------|----------------------------------------------------------|
| Windows  | `C:\xampp\htdocs\attendance-system\`                     |
| macOS    | `/Applications/XAMPP/htdocs/attendance-system/`          |
| Linux    | `/opt/lampp/htdocs/attendance-system/`                   |

The folder MUST be named exactly `attendance-system` (or update `SITE_URL` in `config/config.php`).

---

## Step 2 — Start Apache & MySQL

Open the **XAMPP Control Panel** and click **Start** next to:
- Apache
- MySQL

Green lights = you’re good.

---

## Step 3 — Create the database

### Option A — phpMyAdmin (GUI)
1. Open <http://localhost/phpmyadmin>
2. Click the **Import** tab (top nav).
3. Click **Choose File** → select `database.sql` (inside the project).
4. Scroll down and click **Go**.
5. You should see a success message and the `attendance_system` DB in the left sidebar.

### Option B — Command Line
```bash
# Windows CMD
cd C:\xampp\mysql\bin
mysql -u root -p < C:\xampp\htdocs\attendance-system\database.sql

# macOS / Linux
/Applications/XAMPP/xamppfiles/bin/mysql -u root < /Applications/XAMPP/htdocs/attendance-system/database.sql
```

---

## Step 4 — Run the one-time installer

Open: <http://localhost/attendance-system/install.php>

This script:
- Re-hashes all seed passwords using **your** server’s PHP `password_hash()` (needed because bcrypt hashes are salt-random).
- Generates unique signed QR tokens for the 4 demo students.
- Creates a `.installed` lock file to prevent re-running.

You’ll see a green “Install complete” screen.

**🔒 IMPORTANT:** For security, **delete `install.php`** after this step.

---

## Step 5 — Login

Go to <http://localhost/attendance-system/> — you’ll be redirected to the login page.

| Role    | Username / ID       | Password       |
|---------|---------------------|----------------|
| Admin   | `admin`             | `admin123`     |
| Teacher | `T1001` or `T1002`  | `teacher123`   |
| Student | `S2001` – `S2004`   | `student123`   |

Select the correct **role tab** first, then enter credentials.

---

## Step 6 — Test the QR flow (2 minutes)

1. Login as **Student S2001** → open **My QR Code** → you’ll see a scannable QR.
2. Open a **second browser** (or Incognito) → login as **Teacher T1001** → open **Take Attendance**.
3. Select a subject (e.g., **Data Structures**) → click **Start Scanner** → allow camera.
4. Point the camera at the QR shown on the student window (or print it and scan on phone).
5. 🔔 You’ll hear a beep and see “Aarav Singh marked!” in the right column.
6. Login as **Admin** → **View Attendance** → the record is there.

---

## Common Issues

### ❌ “Database Connection Failed”
- Ensure MySQL is running in XAMPP.
- Check credentials in `config/database.php`. Default XAMPP root has empty password.

### ❌ “Camera permission denied” in scanner
- The scanner requires **HTTPS or localhost**. `http://localhost/...` works.
- Grant camera permission in your browser settings.
- Chrome flag for local IP testing: `chrome://flags/#unsafely-treat-insecure-origin-as-secure`.

### ❌ “Invalid CSRF token”
- You logged in via multiple tabs and sessions clashed. Log out and log in again.

### ❌ Blank white page
- Enable errors: in `config/config.php`, `display_errors` is already ON. Check the exact error and re-import the DB if it complains about a missing table.

---

## Directory Permissions (Linux/macOS)

If you deploy on real Linux, make these writable:
```bash
chmod -R 775 uploads/ qr/ reports/ backups/
```
Windows users can skip this.

---

## Uninstall

1. Drop the DB in phpMyAdmin: `attendance_system` → **Operations** → **Drop the database**.
2. Delete the `attendance-system` folder from `htdocs`.

---

Happy tracking! 🚀
