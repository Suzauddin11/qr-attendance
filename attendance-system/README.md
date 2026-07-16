# QRAttend — QR Code Attendance System

A complete, modern QR-based attendance management system for colleges/schools built with **PHP 8 + MySQL + Bootstrap 5**. Runs out-of-the-box on **XAMPP / LAMP / WAMP**.

![tech](https://img.shields.io/badge/PHP-8%2B-777bb4) ![db](https://img.shields.io/badge/MySQL-5.7%2B-4479a1) ![ui](https://img.shields.io/badge/Bootstrap-5.3-7952b3)

---

## ✨ Features

### Multi-Role System
- **Admin** — Full CRUD on students, teachers, departments, classes, subjects; view/export attendance; database backup.
- **Teacher** — Live QR scanner with camera selection, subject-wise sessions, duplicate detection, marked-students feed, reports.
- **Student** — Personal signed QR code (download/print), attendance %, subject-wise progress bars, full history.

### QR Attendance
- **Signed HMAC-SHA256 tokens** — QR content is `ATTND|student_id|timestamp|signature`, cannot be forged.
- **Client-side generation** with `qrcode.js` (no server library needed).
- **Client-side scanning** with `html5-qrcode` — works on webcam + mobile camera.
- **Duplicate prevention** via unique index `(student_id, subject_id, date)`.
- **QR regeneration** by admin at any time.

### UI / UX
- Modern **Bootstrap 5** admin panel with **indigo/blue accents**.
- **Dark mode** toggle (persisted per browser).
- **DataTables** with search/pagination.
- **SweetAlert2** confirmations & toasts.
- **Chart.js** dashboards (7-day trend + department distribution).
- Fully **responsive** (sidebar collapses on mobile).
- Printable QR ID cards with a single click.

### Reports & Export
- Monthly summary per student (%, presents, lates, total).
- Filtered attendance list (date range, subject, department, student).
- **Excel (.xls)** export.
- **PDF** export (auto-opens browser print dialog — use “Save as PDF”).
- **Database backup** — downloads a complete `.sql` dump.

### Security
- **PDO prepared statements** everywhere (SQL-injection safe).
- **CSRF tokens** on every POST form + AJAX (via `X-CSRF-Token` header).
- **Bcrypt** password hashing (`password_hash` / `password_verify`).
- **HTMLspecialchars** on every output (XSS-safe).
- **Session regeneration** every 30 min + **idle timeout**.
- **HMAC-signed QR tokens** (secret in `config/config.php`).
- `.htaccess` blocks `.sql`, `.md`, `.log`, `.env` downloads.

---

## 🚀 Quick Install (XAMPP)

### 1️⃣ Copy the project
```
C:\xampp\htdocs\attendance-system\   (Windows)
/opt/lampp/htdocs/attendance-system/  (Linux)
/Applications/XAMPP/htdocs/attendance-system/ (macOS)
```

### 2️⃣ Start XAMPP
Start both **Apache** and **MySQL** from XAMPP Control Panel.

### 3️⃣ Create the database
Open **phpMyAdmin** → <http://localhost/phpmyadmin> → click **Import** → choose `database.sql` → **Go**.  
(Or run: `mysql -u root -p < database.sql`)

### 4️⃣ Run the installer (one-time)
Visit <http://localhost/attendance-system/install.php> once. It will:
- Re-hash all seed passwords with your server’s PHP.
- Generate signed QR tokens for the 4 demo students.
- Create a `.installed` lock file.

✅ Delete `install.php` after success.

### 5️⃣ Login
Open <http://localhost/attendance-system/login.php>

| Role    | ID / Username | Password     |
|---------|---------------|--------------|
| Admin   | `admin`       | `admin123`   |
| Teacher | `T1001` / `T1002` | `teacher123` |
| Student | `S2001..S2004` | `student123` |

---

## 📁 Folder Structure

```
attendance-system/
├── admin/                # Admin pages (dashboard, CRUD, reports, backup)
├── teacher/              # Teacher pages (scanner, history, reports)
├── student/              # Student pages (profile, QR, history)
├── ajax/                 # AJAX endpoints (mark_attendance.php)
├── config/               # DB + app config (config.php, database.php)
├── includes/             # Shared partials + helpers (functions.php, auth.php, header/sidebar/footer)
├── assets/
│   ├── css/style.css     # Bootstrap 5 theme + dark mode
│   └── js/main.js        # Theme toggle, DataTables, Charts
├── qr/                   # Reserved for generated QR images (optional)
├── uploads/              # Reserved for user uploads
├── reports/              # Reserved for generated reports
├── backups/              # Reserved for backups
├── index.php             # Router (redirects to login/dashboard)
├── login.php             # Multi-role login
├── logout.php
├── install.php           # One-time installer (delete after use)
├── database.sql          # Full schema + seed data
└── README.md             # This file
```

---

## 📸 Camera & QR Scanner Notes

- The scanner (`html5-qrcode`) **requires HTTPS or `localhost`** for camera access. XAMPP’s `http://localhost` works out of the box.
- On first scan you’ll be prompted for camera permission. Choose your webcam (or mobile back-camera).
- Multiple cameras? Select from the **Camera** dropdown before starting.
- QR codes are rendered client-side via `qrcode.js`, so **no PHP QR library is required**.

---

## 🛠️ Configuration

Edit `config/database.php` if you changed DB credentials:
```php
$DB_HOST='localhost'; $DB_NAME='attendance_system'; $DB_USER='root'; $DB_PASS='';
```

Edit `config/config.php` to change:
```php
define('QR_SECRET_KEY', 'change_this_super_secret_key_for_qr_signing_2024');
define('SESSION_TIMEOUT', 1800); // seconds
date_default_timezone_set('Asia/Kolkata');
```

**⚠️ Change `QR_SECRET_KEY` in production and regenerate all student QR codes** (Admin → Students → Regenerate QR).

---

## 🔐 Security Checklist for Production

- [ ] Change `QR_SECRET_KEY` in `config/config.php`.
- [ ] Change admin default password (`admin/admin123`).
- [ ] Set `ini_set('display_errors', 0)` in `config/config.php`.
- [ ] Delete `install.php`.
- [ ] Use HTTPS.
- [ ] Restrict DB user to only this database.

---

## 📝 License

MIT — free for academic & commercial use.

---

## 🙏 Credits

- Bootstrap 5 & Bootstrap Icons
- Chart.js, DataTables, SweetAlert2
- [`qrcode.js`](https://github.com/davidshimjs/qrcodejs) & [`html5-qrcode`](https://github.com/mebjas/html5-qrcode)
