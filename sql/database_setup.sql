-- Meeting Scheduler CMS Database Setup
-- This file creates the database structure for the Meeting Scheduler CMS

-- Create database
CREATE DATABASE IF NOT EXISTS meeting_scheduler_cms;
USE meeting_scheduler_cms;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Create meetings table
CREATE TABLE IF NOT EXISTS meetings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    meeting_date DATE NOT NULL,
    meeting_time TIME NOT NULL,
    duration INT NOT NULL DEFAULT 60, -- Duration in minutes
    participant_emails TEXT, -- JSON array of participant emails
    status ENUM('scheduled', 'confirmed', 'cancelled', 'completed') DEFAULT 'scheduled',
    location VARCHAR(255),
    meeting_link VARCHAR(500), -- For virtual meetings
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_meeting_date (meeting_date),
    INDEX idx_status (status),
    INDEX idx_user_date (user_id, meeting_date)
);

-- Create meeting_participants table for better participant management
CREATE TABLE IF NOT EXISTS meeting_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meeting_id INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    name VARCHAR(100),
    status ENUM('invited', 'accepted', 'declined', 'tentative') DEFAULT 'invited',
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE,
    INDEX idx_meeting_id (meeting_id),
    INDEX idx_email (email),
    UNIQUE KEY unique_meeting_participant (meeting_id, email)
);

-- Create user_sessions table for session management
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL UNIQUE,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session_token (session_token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at)
);

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES 
('admin', 'admin@example.com', '$2y$10$3gBOn3K/P3/3XMhyVKlRa.gvurWZ8ErqJ4SIkx96nGsJKPte.aEYm', 'Admin', 'User');

-- Insert sample meetings for demonstration
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location) VALUES 
(1, 'Project Kickoff Meeting', 'Initial meeting to discuss project requirements and timeline', '2025-01-15', '10:00:00', 90, '["john@example.com", "jane@example.com"]', 'scheduled', 'Conference Room A'),
(1, 'Weekly Team Standup', 'Regular weekly team synchronization meeting', '2025-01-20', '09:00:00', 30, '["team@example.com"]', 'confirmed', 'Virtual - Zoom'),
(1, 'Client Presentation', 'Present final deliverables to the client', '2025-01-25', '14:00:00', 60, '["client@example.com", "manager@example.com"]', 'scheduled', 'Client Office');

-- Create indexes for better performance
CREATE INDEX idx_meetings_datetime ON meetings(meeting_date, meeting_time);
CREATE INDEX idx_meetings_user_status ON meetings(user_id, status);

-- Create view for upcoming meetings
CREATE VIEW upcoming_meetings AS
SELECT 
    m.*,
    u.first_name,
    u.last_name,
    u.email as organizer_email,
    CONCAT(m.meeting_date, ' ', m.meeting_time) as datetime_sort
FROM meetings m
JOIN users u ON m.user_id = u.id
WHERE m.meeting_date >= CURDATE()
ORDER BY m.meeting_date, m.meeting_time;

-- Create view for past meetings
CREATE VIEW past_meetings AS
SELECT 
    m.*,
    u.first_name,
    u.last_name,
    u.email as organizer_email,
    CONCAT(m.meeting_date, ' ', m.meeting_time) as datetime_sort
FROM meetings m
JOIN users u ON m.user_id = u.id
WHERE m.meeting_date < CURDATE()
ORDER BY m.meeting_date DESC, m.meeting_time DESC;

