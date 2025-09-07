-- Create database
CREATE DATABASE IF NOT EXISTS hackathon;
USE hackathon;

-- Create reports table
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    details TEXT NOT NULL,
    status ENUM('Pending','Resolved') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert some sample data (optional, for testing)
INSERT INTO reports (name, category, details, status) VALUES
('Arun Kumar', 'Safety', 'Broken light near library', 'Pending'),
('Fatimah Ali', 'Lost & Found', 'Lost wallet in cafeteria', 'Resolved'),
('John Doe', 'Harassment', 'Reported bullying case in dorm', 'Pending');
