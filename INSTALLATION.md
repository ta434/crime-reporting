# Installation Guide

## Windows (XAMPP)
1. Install XAMPP with PHP 8.3+ and MySQL/MariaDB.
2. Start Apache and MySQL.
3. Copy project to `C:\xampp\htdocs\crime-reporting`.
4. Run `C:\xampp\mysql\bin\mysql.exe -u root -p < database/schema.sql`.
5. Update `config/database.php` if credentials differ.
6. Open `http://localhost/crime-reporting/index.php`.

## Linux
```bash
sudo apt install php8.3 php8.3-mysql php8.3-mbstring apache2 mariadb-server
mysql -u root -p < database/schema.sql
sudo a2enmod rewrite headers
```
Set document root only to the public directory or block direct access to `config`, `models`, `database`, and `uploads` in Apache/Nginx.

## Apache Security Example
```apache
<Directory "/path/to/project/config">
 Require all denied
</Directory>
<Directory "/path/to/project/database">
 Require all denied
</Directory>
```

## Google Maps
Use Maps JavaScript API key, HTTP referrer restrictions and billing alerts. Coordinates are stored server-side and can operate without Google Maps if latitude/longitude are supplied manually.

## Password and SMTP
Create passwords using `password_hash()` and configure a verified SMTP provider for production notification delivery.
