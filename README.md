# Crime Reporting & Management System

A production-oriented MVC-style PHP 8+ web application for citizen crime reporting and police case administration.

## Implemented Features
- Citizen registration/login, complaint submission, evidence upload, history and tracking
- Police assignment, investigation status updates, notes and printable reports
- Admin analytics, case assignment, station/user CRUD, audit and reports
- Bootstrap 5 responsive UI, dark/light theme, AJAX-ready API endpoint
- PDO prepared statements, bcrypt password support, CSRF protection, secure sessions, MIME/size upload validation

## Stack
PHP 8.3+, MySQL 8/MariaDB 10.6+, Bootstrap 5.3, Chart.js 4, JavaScript ES2020.

## Folder Structure
See project root: `config`, `controllers`, `models`, `views`, `assets`, `uploads`, `database`, `helpers`, `citizen`, `officer`, `admin`, `api`.

## Installation
1. Install PHP 8.3, MySQL/MariaDB and Apache/Nginx.
2. Copy the project below the web root.
3. Import: `mysql -u root -p < database/schema.sql`
4. Set DB and app environment variables or edit `config/database.php` and `config/app.php`.
5. Create an uploads directory outside the public web root in production; map it securely if required.
6. Start Apache/PHP server and open `/index.php`.

Windows XAMPP example:
- Place project in `C:\xampp\htdocs\crime-reporting`
- Open `http://localhost/crime-reporting/index.php`
- Ensure `session.save_path` and `uploads` are writable.

## Database Users
Create passwords using:
```php
password_hash('ChangeMe@2026', PASSWORD_BCRYPT, ['cost' => 12]);
```
Update the `users.password_hash` column. Do not ship demo credentials.

## Security Notes
- Configure HTTPS and set `session.cookie_secure` in PHP when deployed.
- Set restrictive file permissions: uploads `0750`, PHP application `0644/0755`.
- Do not execute uploaded files. Store uploads outside document root for real deployment.
- Replace placeholder map integration by using Google Maps JavaScript API with API key restrictions and server-side key handling.
- Add SMTP delivery for forgotten passwords and status notification emails.
- Add rate limiting and account lockout before internet exposure.

## API
`GET /api/complaints.php` returns JSON for an authenticated browser session.
Unauthorized requests return HTTP 401. Add JWT/OAuth2 before exposing to third-party clients.

## Production Checklist
- HTTPS/HSTS, CSP, Referrer-Policy and secure Cookie flags
- Backup and restore procedure
- MySQL least-privilege account
- Logs and monitoring
- Malware scan for uploads
- CAPTCHA and abuse monitoring
- Privacy retention policy and encryption at rest
