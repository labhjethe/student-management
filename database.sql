CREATE DATABASE IF NOT EXISTS practical_student_app;
USE practical_student_app;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    course VARCHAR(80) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    enrollment_date DATE NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, course, phone, enrollment_date, status) VALUES
('Aarav Sharma', 'aarav.sharma@example.com', 'BCA', '9876543210', '2025-07-10', 'Active'),
('Priya Patel', 'priya.patel@example.com', 'BSc IT', '9876501234', '2025-08-02', 'Active'),
('Rahul Verma', 'rahul.verma@example.com', 'MCA', '9123456780', '2025-06-18', 'Inactive');
