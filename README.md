# Enrollment demo (Elementary school)

This is a small demo enrollment and attendance app built with plain PHP and SQLite for local development (works under XAMPP).

Files of interest:
- `config.php` - paths and notification settings
- `db.php` - PDO helper for SQLite
- `create_db.php` - run once to create DB and insert sample students
- `index.php` - main menu
- `enroll.php` - enroll new student form
- `students.php` - list students
- `attendance.php` - mark attendance per date
- `mark_attendance.php` - save attendance and notify absences
- `notify.php` - sends or logs absence notifications

Setup
-----
1. Place the `enrollment` folder under your web root (for XAMPP: `C:\xampp\htdocs\myproject\enrollment`).
2. Start Apache in XAMPP Control Panel.
3. Run the DB creation script:

```
php C:\xampp\htdocs\myproject\enrollment\create_db.php
```

Or open in your browser:

http://localhost/myproject/enrollment/create_db.php

4. Open the app: http://localhost/myproject/enrollment/index.php

Notifications
-------------
- By default notifications attempt to use `mail()`. On XAMPP you likely need to configure SMTP or use an external mailer. The app writes notification attempts to `notifications.log`.
- Edit `config.php` to change `notification_from` or the log path.

Security
--------
- This is a demo. Add authentication, input validation, CSRF protection, and sanitize outputs for production.
