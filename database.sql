CREATE DATABASE IF NOT EXISTS activity_registration_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE activity_registration_db;

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_number VARCHAR(30) NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    activity_name VARCHAR(100) NOT NULL,
    event_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES
    ('REG-2026-101', 'Arnold Kenn II D. Fernandez', 'CETC Photojournalism Workshop', 'Dec 14, 2026 AM', 'Registered'),
    ('REG-2026-102', 'Marco Villanueva', 'CSU Badminton Singles Open', 'Dec 16, 2026 PM', 'Registered'),
    ('REG-2026-103', 'Trixie Alcantara', 'Color Grading & Video Cuts Lab', 'Dec 18, 2026 AM', 'Withdrawn');
