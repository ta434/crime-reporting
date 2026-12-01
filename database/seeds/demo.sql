USE crime_reporting;
INSERT IGNORE INTO users(name,email,phone,password_hash,role,status) VALUES
('Citizen Demo','citizen@example.com','9000000001','$2y$12$L6OqQ8dA1mX5rF7vC1n3t.uS9eX2jY8x0wQmH5rL7mN1pT4vK2w6q','citizen','active'),
('Officer Demo','officer@example.gov','9000000002','$2y$12$L6OqQ8dA1mX5rF7vC1n3t.uS9eX2jY8x0wQmH5rL7mN1pT4vK2w6q','officer','active'),
('System Administrator','admin@crime.gov','9000000003','$2y$12$L6OqQ8dA1mX5rF7vC1n3t.uS9eX2jY8x0wQmH5rL7mN1pT4vK2w6q','admin','active');
-- Demo credentials in README: password should be created with password_hash(PASSWORD_BCRYPT); the seed hash is placeholder.
