CREATE DATABASE IF NOT EXISTS mama_njeri_kitchen
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mama_njeri_kitchen;

CREATE TABLE IF NOT EXISTS reservations (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  guests TINYINT UNSIGNED NOT NULL,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  special_requests VARCHAR(1000) NULL,
  status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_reservation_date (reservation_date),
  INDEX idx_customer_email (email)
) ENGINE=InnoDB;
