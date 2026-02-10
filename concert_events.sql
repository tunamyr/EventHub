-- Concert & Event Tracking Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS concert_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE concert_events;

-- Users table (Admin, Organizer, Attendee)
DROP TABLE IF EXISTS `registrations`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'organizer', 'attendee') NOT NULL DEFAULT 'attendee',
    `is_approved` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `phone` VARCHAR(20) DEFAULT NULL,
    `organization` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Events table
CREATE TABLE `events` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `organizer_id` INT(11) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `artist` VARCHAR(255),
    `venue` VARCHAR(255) NOT NULL,
    `location` VARCHAR(255) NOT NULL,
    `event_date` DATE NOT NULL,
    `event_time` TIME NOT NULL,
    `capacity` INT(11) DEFAULT 100,
    `price` DECIMAL(10,2) DEFAULT 0.00,
    `poster` VARCHAR(255) NOT NULL,
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`organizer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Registrations table (attendees registered for events)
CREATE TABLE `registrations` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `event_id` INT(11) NOT NULL,
    `registered_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_registration` (`user_id`, `event_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Admin user (password: admin123)
INSERT INTO `users` (`email`, `password`, `name`, `role`, `is_approved`, `is_active`) VALUES
('admin@concerts.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin', 1, 1);

-- Insert sample organizers
INSERT INTO `users` (`email`, `password`, `name`, `role`, `is_approved`, `is_active`, `phone`, `organization`) VALUES
('livenation@events.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Live Nation Turkey', 'organizer', 1, 1, '+90 555 123 4567', 'Live Nation Entertainment'),
('pozitif@events.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pozitif Live', 'organizer', 1, 1, '+90 555 234 5678', 'Pozitif Organization'),
('neworganizer@events.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'New Events Co.', 'organizer', 0, 1, '+90 555 345 6789', 'New Events Company');

-- Insert sample attendees
INSERT INTO `users` (`email`, `password`, `name`, `role`, `is_approved`, `is_active`, `phone`) VALUES
('john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'attendee', 1, 1, '+90 555 111 2222'),
('jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 'attendee', 1, 1, '+90 555 333 4444'),
('ali@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ali Yilmaz', 'attendee', 1, 1, '+90 555 555 6666');

-- Insert sample events
INSERT INTO `events` (`organizer_id`, `title`, `description`, `artist`, `venue`, `location`, `event_date`, `event_time`, `capacity`, `price`, `poster`, `status`) VALUES
(2, 'Tarkan Live in Concert', 'The legendary Turkish pop star Tarkan performs his greatest hits in an unforgettable night.', 'Tarkan', 'Volkswagen Arena', 'Istanbul, Turkey', '2025-03-15', '21:00:00', 5000, 450.00, 'tarkan.jpg', 'approved'),
(2, 'Coldplay World Tour 2025', 'Coldplay brings their spectacular Music of the Spheres World Tour to Turkey.', 'Coldplay', 'Ataturk Olympic Stadium', 'Istanbul, Turkey', '2025-06-20', '20:30:00', 50000, 1200.00, 'coldplay.jpg', 'approved'),
(3, 'Jazz Night Istanbul', 'An evening of smooth jazz featuring local and international artists.', 'Various Artists', 'Zorlu PSM', 'Istanbul, Turkey', '2025-02-14', '19:30:00', 800, 180.00, 'jazz.jpg', 'approved'),
(3, 'Electronic Music Festival', 'Three days of the best electronic music with world-renowned DJs.', 'Multiple DJs', 'KucukCiftlik Park', 'Istanbul, Turkey', '2025-07-10', '16:00:00', 15000, 350.00, 'electronic.jpg', 'approved'),
(2, 'Sezen Aksu Tribute Concert', 'A special tribute concert celebrating the music of Sezen Aksu.', 'Various Artists', 'Harbiye Cemil Topuzlu', 'Istanbul, Turkey', '2025-04-25', '20:00:00', 3500, 280.00, 'sezen.jpg', 'approved'),
(3, 'Rock Legends Night', 'Classic rock covers by the best tribute bands in the country.', 'Rock Tribute Bands', 'IF Performance Hall', 'Ankara, Turkey', '2025-05-18', '21:00:00', 1200, 120.00, 'rock.jpg', 'pending'),
(2, 'Summer Beach Festival', 'Beach party with live music, DJs, and summer vibes.', 'Various', 'Cesme Beach Arena', 'Izmir, Turkey', '2025-08-01', '14:00:00', 8000, 200.00, 'beach.jpg', 'approved');

-- Insert sample registrations
INSERT INTO `registrations` (`user_id`, `event_id`) VALUES
(5, 1), (5, 2), (5, 3),
(6, 1), (6, 4),
(7, 2), (7, 3), (7, 5);

-- Note: All sample passwords are 'password' hashed with bcrypt

