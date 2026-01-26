-- One-shot setup for TiDB Cloud / MySQL compatible
--
-- If you already created a database in TiDB Cloud, you can:
-- - remove the CREATE DATABASE / USE lines, OR
-- - change `ronda` below to your DB_NAME.

CREATE DATABASE IF NOT EXISTS `ronda` DEFAULT CHARACTER SET utf8mb4;
USE `ronda`;

-- ---------- Schema ----------
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  name VARCHAR(100) NULL,
  role VARCHAR(20) NOT NULL, -- 'admin' | 'almadani'
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS schedules (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  sort_order INT NOT NULL DEFAULT 0,
  day_name VARCHAR(20) NOT NULL,
  start_time VARCHAR(10) NOT NULL,
  end_time VARCHAR(10) NOT NULL,
  notes VARCHAR(120) NULL,
  PRIMARY KEY (id),
  KEY idx_schedules_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS coordinators (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NULL,
  area VARCHAR(100) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sessions table (recommended for serverless deployments like Vercel)
CREATE TABLE IF NOT EXISTS sessions (
  id VARCHAR(128) NOT NULL,
  data BLOB NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sessions_updated_at (updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Seed (idempotent-ish) ----------
-- Passwords: admin12345 / almadani12345
INSERT INTO users (username, name, role, password_hash) VALUES
('admin', 'Administrator', 'admin', '$2y$10$jF0gbK0KZypFZBZAYYmhd.Em6iCvxVwXs1wcuwEU2GaW2e8tBDuAe'),
('almadani', 'User Almadani', 'almadani', '$2y$10$/GY4aw1g8BsaiGpE3kURO.QOAZO5JBwAjE9iprINn3T2iPqwY3iY2')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  role = VALUES(role),
  password_hash = VALUES(password_hash);

-- Schedules (insert if not exists)
INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 1, 'Senin',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Senin' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 2, 'Selasa', '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Selasa' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 3, 'Rabu',   '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Rabu' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 4, 'Kamis',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Kamis' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 5, 'Jumat',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Jumat' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 6, 'Sabtu',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Sabtu' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 7, 'Minggu', '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Minggu' AND start_time='22:00' AND end_time='02:00');

-- Coordinators (insert if not exists by name)
INSERT INTO coordinators (name, phone, area)
SELECT 'Pak Budi', '0812-0000-0001', 'Blok A'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Pak Budi');

INSERT INTO coordinators (name, phone, area)
SELECT 'Bu Sari',  '0812-0000-0002', 'Blok B'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Bu Sari');

INSERT INTO coordinators (name, phone, area)
SELECT 'Mas Andi', '0812-0000-0003', 'Blok C'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Mas Andi');
