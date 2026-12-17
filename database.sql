CREATE DATABASE IF NOT EXISTS manajemen_user
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE manajemen_user;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  level ENUM('admin', 'pegawai', 'pengurus') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

-- Hash password untuk nilai contoh "password".
INSERT INTO users (nama, username, password, level) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Ayu Pegawai', 'pegawai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pegawai'),
('Budi Pengurus', 'pengurus', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengurus')
ON DUPLICATE KEY UPDATE nama = VALUES(nama), level = VALUES(level);
