-- Seed data for local development
-- Passwords: admin12345 / almadani12345

INSERT INTO users (username, name, role, password_hash) VALUES
('admin', 'Administrator', 'admin', '$2y$10$jF0gbK0KZypFZBZAYYmhd.Em6iCvxVwXs1wcuwEU2GaW2e8tBDuAe'),
('almadani', 'User Almadani', 'almadani', '$2y$10$/GY4aw1g8BsaiGpE3kURO.QOAZO5JBwAjE9iprINn3T2iPqwY3iY2');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes) VALUES
(1, 'Senin',  '22:00', '02:00', 'Shift 1'),
(2, 'Selasa', '22:00', '02:00', 'Shift 1'),
(3, 'Rabu',   '22:00', '02:00', 'Shift 1'),
(4, 'Kamis',  '22:00', '02:00', 'Shift 1'),
(5, 'Jumat',  '22:00', '02:00', 'Shift 1'),
(6, 'Sabtu',  '22:00', '02:00', 'Shift 1'),
(7, 'Minggu', '22:00', '02:00', 'Shift 1');

INSERT INTO coordinators (name, phone, area) VALUES
('Pak Budi', '0812-0000-0001', 'Blok A'),
('Bu Sari',  '0812-0000-0002', 'Blok B'),
('Mas Andi', '0812-0000-0003', 'Blok C');
