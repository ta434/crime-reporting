# Database Setup

1. Start MySQL 8 or MariaDB 10.6+.
2. Run `mysql -u root -p < database/schema.sql`.
3. Configure environment variables or `config/database.php`.
4. Generate secure passwords using:
   ```php
   echo password_hash('StrongPassword@123', PASSWORD_BCRYPT, ['cost' => 12]);
   ```
