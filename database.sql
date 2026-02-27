-- Student Assistant Database
-- Import this file into phpMyAdmin

CREATE DATABASE IF NOT EXISTS student_assistant;
USE student_assistant;

-- Drop tables if they exist (in reverse order of dependencies)
DROP TABLE IF EXISTS saved_projects;
DROP TABLE IF EXISTS user_recommendations;
DROP TABLE IF EXISTS project_ideas;
DROP TABLE IF EXISTS decision_rules;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admin;

-- Admin table
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin (username: admin, password: admin)
INSERT INTO admin (username, password) VALUES 
('admin', 'admin');

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE decision_rules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    interest VARCHAR(50) NOT NULL,
    difficulty VARCHAR(50) NOT NULL,
    goal VARCHAR(50) NOT NULL,
    time_available VARCHAR(50) NOT NULL,
    result_text TEXT NOT NULL
);

-- Sample decision rules
INSERT INTO decision_rules (interest, difficulty, goal, time_available, result_text) VALUES
('Logic', 'Easy', 'Job', 'Short', 'You should start with Web Development (HTML, CSS, PHP, MySQL). It has high demand and quick learning curve.'),
('Logic', 'Easy', 'Job', 'Long', 'Learn Full Stack Development (Frontend + Backend + Database). Master JavaScript frameworks like React.'),
('Logic', 'Medium', 'Job', 'Short', 'Focus on Backend Development with PHP or Node.js. Learn REST APIs and database design.'),
('Logic', 'Hard', 'Job', 'Long', 'Dive into System Programming or Cloud Architecture. Learn Docker, Kubernetes, and microservices.'),
('Design', 'Easy', 'Job', 'Short', 'Start with UI/UX Design basics and Frontend Development (HTML, CSS, JavaScript).'),
('Design', 'Easy', 'Knowledge', 'Short', 'Learn Graphic Design tools like Figma, Adobe XD, and basic web design principles.'),
('Theory', 'Easy', 'Knowledge', 'Short', 'Study Computer Fundamentals, Data Structures basics, and Algorithm concepts.'),
('Theory', 'Medium', 'Marks', 'Long', 'Focus on Data Structures & Algorithms, Database Management Systems, and Operating Systems.'),
('Logic', 'Easy', 'Marks', 'Short', 'Build simple projects in PHP or Python. Focus on practical implementation for good grades.'),
('Logic', 'Medium', 'Knowledge', 'Long', 'Learn Data Science with Python, Machine Learning basics, and statistical analysis.');

-- Project ideas table
CREATE TABLE project_ideas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    language VARCHAR(50) NOT NULL,
    level VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    features TEXT NOT NULL
);

-- Sample project ideas
INSERT INTO project_ideas (title, language, level, type, description, features) VALUES
('Student Management System', 'PHP', 'Beginner', 'Web', 'A web application to manage student records, attendance, and grades.', 'Student CRUD, Attendance tracking, Grade management, Report generation'),
('E-Commerce Website', 'PHP', 'Intermediate', 'Web', 'Online shopping platform with cart, payment integration, and order management.', 'Product catalog, Shopping cart, User authentication, Order tracking, Admin panel'),
('Library Management System', 'PHP', 'Beginner', 'Web', 'Manage books, members, and book issuing/returning process.', 'Book inventory, Member management, Issue/Return books, Fine calculation'),
('Chatbot Assistant', 'Python', 'Intermediate', 'AI', 'AI-powered chatbot using NLP for customer support or information retrieval.', 'Natural language processing, Intent recognition, Response generation, Training interface'),
('Expense Tracker', 'PHP', 'Beginner', 'Web', 'Track personal expenses, categorize spending, and generate reports.', 'Expense entry, Category management, Monthly reports, Budget alerts'),
('Weather App', 'Java', 'Beginner', 'Android', 'Mobile app showing weather forecast using API integration.', 'Current weather, 7-day forecast, Location detection, Weather alerts'),
('Hospital Management', 'PHP', 'Final Year', 'Web', 'Complete hospital system with patient, doctor, and appointment management.', 'Patient records, Doctor scheduling, Appointment booking, Billing system, Pharmacy management'),
('Face Recognition System', 'Python', 'Final Year', 'AI', 'Face detection and recognition system using deep learning.', 'Face detection, Recognition model, Database management, Real-time processing'),
('Online Quiz System', 'PHP', 'Intermediate', 'Web', 'Create and conduct online quizzes with automatic grading.', 'Quiz creation, Timer, Auto grading, Result analysis, Leaderboard'),
('Inventory Management', 'Java', 'Intermediate', 'Desktop', 'Desktop application for managing product inventory and sales.', 'Stock management, Sales tracking, Supplier management, Reports');

-- User recommendations history
CREATE TABLE user_recommendations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    interest VARCHAR(50) NOT NULL,
    difficulty VARCHAR(50) NOT NULL,
    goal VARCHAR(50) NOT NULL,
    time_available VARCHAR(50) NOT NULL,
    recommendation_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Saved projects
CREATE TABLE saved_projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    project_id INT NOT NULL,
    saved_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES project_ideas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_save (user_id, project_id)
);
