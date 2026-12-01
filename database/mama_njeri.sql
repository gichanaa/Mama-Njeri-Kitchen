CREATE DATABASE IF NOT EXISTS mama_njeri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mama_njeri;
CREATE TABLE IF NOT EXISTS reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    reservation_date DATE NOT NULL,
    guests TINYINT UNSIGNED NOT NULL,
    preferred_meal VARCHAR(80) NULL,
    special_requests TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT valid_guest_count CHECK (guests BETWEEN 1 AND 30)
) ENGINE=InnoDB;
