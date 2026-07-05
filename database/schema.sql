-- ============================================
-- Student Assignment System - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS student_assignment_system;
USE student_assignment_system;

-- ============================================
-- Table: users (both students & teachers)
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher') NOT NULL DEFAULT 'student',
    department VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- Table: assignments (created by teachers)
-- ============================================
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    description TEXT,
    due_date DATE NOT NULL,
    teacher_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- Table: submissions (submitted by students)
-- ============================================
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    comments TEXT,
    status ENUM('pending', 'submitted', 'graded') NOT NULL DEFAULT 'pending',
    grade VARCHAR(5) DEFAULT NULL,
    submitted_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_submission (assignment_id, student_id)
);

-- ============================================
-- Sample Data (for testing - optional)
-- ============================================

-- Sample teacher (password: teacher123 - will be hashed properly in PHP)
-- INSERT INTO users (name, email, password, role, department) VALUES
-- ('Ali Teacher', 'teacher@test.com', '$2y$10$examplehashwillgohere', 'teacher', 'Computer Science');

-- Sample student
-- INSERT INTO users (name, email, password, role, department) VALUES
-- ('John Student', 'student@test.com', '$2y$10$examplehashwillgohere', 'student', 'Computer Science');
