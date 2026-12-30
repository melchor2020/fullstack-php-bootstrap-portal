CREATE DATABASE IF NOT EXISTS portal_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE portal_db;

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    environment VARCHAR(40) NOT NULL DEFAULT 'production',
    status VARCHAR(30) NOT NULL DEFAULT 'operational',
    notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (name, environment, status, notes) VALUES
('Nginx Edge Proxy', 'production', 'operational', 'Reverse proxy and TLS termination'),
('PostgreSQL Primary', 'production', 'operational', 'Automated daily backups verified');
