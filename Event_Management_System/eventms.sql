-- SQL for Event Management System (database: eventms)
CREATE DATABASE IF NOT EXISTS `eventms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `eventms`;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  location VARCHAR(150),
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  capacity INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  attendee_name VARCHAR(120) NOT NULL,
  attendee_email VARCHAR(120) NOT NULL,
  phone VARCHAR(30),
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample events
INSERT INTO events (title, description, location, start_time, end_time, capacity) VALUES
('Tech Talk: Intro to Databases', 'An introductory talk on relational databases, SQL, and best practices.', 'Lecture Hall A', '2025-11-05 10:30:00', '2025-11-05 12:00:00', 100),
('Hackathon Kickoff', 'Open hackathon for students. Form teams and build something awesome!', 'Computer Lab 2', '2025-11-12 09:00:00', '2025-11-13 18:00:00', 200),
('Workshop: Web Dev Basics', 'Hands-on workshop covering HTML, CSS, and basic PHP.', 'Lab 3', '2025-11-20 14:00:00', '2025-11-20 17:00:00', 50);

-- (no sample registrations by default)
