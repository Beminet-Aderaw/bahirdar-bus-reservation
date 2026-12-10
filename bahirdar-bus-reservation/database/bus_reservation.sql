CREATE DATABASE IF NOT EXISTS bus_reservation
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bus_reservation;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS routes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    duration VARCHAR(60) NOT NULL DEFAULT '',
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY route_pair (origin, destination)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS buses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    plate_number VARCHAR(30) NOT NULL UNIQUE,
    capacity SMALLINT UNSIGNED NOT NULL,
    company VARCHAR(100) NOT NULL DEFAULT 'Bahirdar Bus',
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trips (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    route_id INT UNSIGNED NOT NULL,
    bus_id INT UNSIGNED NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    fare DECIMAL(10,2) NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT trips_route_fk FOREIGN KEY (route_id) REFERENCES routes(id),
    CONSTRAINT trips_bus_fk FOREIGN KEY (bus_id) REFERENCES buses(id),
    KEY trips_route_active (route_id, active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(24) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    trip_id INT UNSIGNED NOT NULL,
    travel_date DATE NOT NULL,
    seat_number SMALLINT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_method VARCHAR(40) DEFAULT NULL,
    payment_reference VARCHAR(80) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT reservations_user_fk FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT reservations_trip_fk FOREIGN KEY (trip_id) REFERENCES trips(id),
    KEY reservation_seat_lookup (trip_id, travel_date, seat_number, status),
    KEY reservation_user_lookup (user_id, created_at)
) ENGINE=InnoDB;

INSERT IGNORE INTO routes (origin, destination, duration) VALUES
('Bahir Dar', 'Addis Ababa', '10-11 hours'),
('Bahir Dar', 'Gondar', '3-4 hours'),
('Bahir Dar', 'Debre Markos', '4-5 hours'),
('Bahir Dar', 'Hawassa', '12-13 hours');

INSERT IGNORE INTO buses (name, plate_number, capacity, company) VALUES
('Abay Express', '3-00123-BD', 40, 'Abay'),
('Selam Coach', '3-00456-BD', 40, 'Selam'),
('Tana Luxury', '3-00789-BD', 36, 'Tana');

INSERT INTO trips (route_id, bus_id, departure_time, arrival_time, fare)
SELECT r.id, b.id, '06:00:00', '16:30:00', 1250.00
FROM routes r JOIN buses b ON b.plate_number = '3-00123-BD'
WHERE r.origin = 'Bahir Dar' AND r.destination = 'Addis Ababa'
AND NOT EXISTS (SELECT 1 FROM trips t WHERE t.route_id = r.id AND t.bus_id = b.id);

INSERT INTO trips (route_id, bus_id, departure_time, arrival_time, fare)
SELECT r.id, b.id, '07:30:00', '11:00:00', 450.00
FROM routes r JOIN buses b ON b.plate_number = '3-00456-BD'
WHERE r.origin = 'Bahir Dar' AND r.destination = 'Gondar'
AND NOT EXISTS (SELECT 1 FROM trips t WHERE t.route_id = r.id AND t.bus_id = b.id);

INSERT INTO trips (route_id, bus_id, departure_time, arrival_time, fare)
SELECT r.id, b.id, '05:30:00', '10:00:00', 600.00
FROM routes r JOIN buses b ON b.plate_number = '3-00789-BD'
WHERE r.origin = 'Bahir Dar' AND r.destination = 'Debre Markos'
AND NOT EXISTS (SELECT 1 FROM trips t WHERE t.route_id = r.id AND t.bus_id = b.id);

-- Register an account, then grant administrator access with:
-- UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
