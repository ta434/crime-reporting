CREATE DATABASE IF NOT EXISTS crime_reporting CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crime_reporting;

CREATE TABLE police_stations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, address VARCHAR(255) NOT NULL,
 latitude DECIMAL(10,7) NULL, longitude DECIMAL(10,7) NULL, phone VARCHAR(30), email VARCHAR(150), is_active TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_station_name(name), INDEX idx_station_active(is_active)
) ENGINE=InnoDB;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL,
 phone VARCHAR(30), password_hash VARCHAR(255) NOT NULL, role ENUM('citizen','officer','admin') NOT NULL DEFAULT 'citizen',
 station_id INT UNSIGNED NULL, status ENUM('active','inactive','blocked') DEFAULT 'active',
 remember_token VARCHAR(255) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_users_email(email), INDEX idx_users_role(role), INDEX idx_users_station(station_id),
 CONSTRAINT fk_users_station FOREIGN KEY(station_id) REFERENCES police_stations(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE crime_categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE, description VARCHAR(255), is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE complaints (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, complaint_code VARCHAR(30) NOT NULL,
 citizen_id INT UNSIGNED NOT NULL, category_id INT UNSIGNED NOT NULL, station_id INT UNSIGNED NULL, assigned_officer_id INT UNSIGNED NULL,
 title VARCHAR(180) NOT NULL, description TEXT NOT NULL, incident_address VARCHAR(255) NOT NULL,
 latitude DECIMAL(10,7) NULL, longitude DECIMAL(10,7) NULL,
 incident_at DATETIME NOT NULL, status ENUM('pending','under_investigation','resolved','closed','rejected') DEFAULT 'pending',
 priority ENUM('low','medium','high','critical') DEFAULT 'medium', rejection_reason TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_complaint_code(complaint_code),
 INDEX idx_complaint_status(status), INDEX idx_complaint_category(category_id), INDEX idx_complaint_citizen(citizen_id),
 INDEX idx_complaint_officer(assigned_officer_id), INDEX idx_complaint_station(station_id), INDEX idx_complaint_created(created_at),
 CONSTRAINT fk_complaint_citizen FOREIGN KEY(citizen_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_complaint_category FOREIGN KEY(category_id) REFERENCES crime_categories(id),
 CONSTRAINT fk_complaint_station FOREIGN KEY(station_id) REFERENCES police_stations(id) ON DELETE SET NULL,
 CONSTRAINT fk_complaint_officer FOREIGN KEY(assigned_officer_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE evidence (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, complaint_id BIGINT UNSIGNED NOT NULL, uploaded_by INT UNSIGNED NOT NULL,
 original_name VARCHAR(255) NOT NULL, stored_name VARCHAR(255) NOT NULL, file_type VARCHAR(100) NOT NULL,
 file_size INT UNSIGNED NOT NULL, description VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_evidence_complaint(complaint_id), INDEX idx_evidence_user(uploaded_by),
 CONSTRAINT fk_evidence_complaint FOREIGN KEY(complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
 CONSTRAINT fk_evidence_user FOREIGN KEY(uploaded_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE case_notes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, complaint_id BIGINT UNSIGNED NOT NULL, officer_id INT UNSIGNED NOT NULL,
 note TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_notes_complaint(complaint_id), INDEX idx_notes_officer(officer_id),
 CONSTRAINT fk_notes_complaint FOREIGN KEY(complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
 CONSTRAINT fk_notes_officer FOREIGN KEY(officer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE case_status_history (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, complaint_id BIGINT UNSIGNED NOT NULL, changed_by INT UNSIGNED NOT NULL,
 old_status VARCHAR(30), new_status VARCHAR(30) NOT NULL, remarks TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_history_complaint(complaint_id), INDEX idx_history_created(created_at),
 CONSTRAINT fk_history_complaint FOREIGN KEY(complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
 CONSTRAINT fk_history_user FOREIGN KEY(changed_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE notifications (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, complaint_id BIGINT UNSIGNED NULL,
 title VARCHAR(150) NOT NULL, message TEXT NOT NULL, is_read TINYINT(1) DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_notification_user_read(user_id,is_read),
 CONSTRAINT fk_notification_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_notification_complaint FOREIGN KEY(complaint_id) REFERENCES complaints(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE password_resets (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, email VARCHAR(150) NOT NULL, token_hash VARCHAR(255) NOT NULL,
 expires_at DATETIME NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_reset_email(email)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, action VARCHAR(100) NOT NULL,
 entity_type VARCHAR(100), entity_id VARCHAR(100), ip_address VARCHAR(45), user_agent VARCHAR(255), details JSON,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_audit_user(user_id), INDEX idx_audit_action(action), INDEX idx_audit_created(created_at),
 CONSTRAINT fk_audit_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO police_stations(name,address,phone,email) VALUES ('Central Police Station','Central District, Main Road','100','central@example.gov');
INSERT INTO crime_categories(name,description) VALUES ('Theft','Property theft'),('Assault','Physical violence'),('Fraud','Financial or digital fraud'),('Cybercrime','Online crime'),('Other','Other criminal activity');
INSERT INTO users(name,email,password_hash,role,status) VALUES
 ('System Administrator','admin@crime.gov','$2y$12$M1pPqKbK5RkzC9p7z1xJ3u0gI9x2lQ9k6bV7w8zQ3pP9aJr5lN7mO','admin','active');
-- Replace demo password hash before use. Generate with password_hash('Admin@123', PASSWORD_BCRYPT).