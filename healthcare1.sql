-- Create Database
CREATE DATABASE healthcare1;
USE healthcare1;

-- Users Table (For Registration)
CREATE TABLE Registration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    address TEXT NOT NULL
);

-- Appointments Table (With Foreign Key Reference)
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    email VARCHAR(100) NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    disease_description TEXT NOT NULL,
    status ENUM('Booked', 'Cancelled') DEFAULT 'Booked',
    FOREIGN KEY (email) REFERENCES Registration(email) ON DELETE CASCADE
);

-- Feedback Table
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    feedback TEXT NOT NULL
);

-- Contact Messages Table
CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    message TEXT NOT NULL
);

-- Sample Data
INSERT INTO Registration (first_name, last_name, gender, email, password, contact_number, address) VALUES 
('John', 'Doe', 'Male', 'john@example.com', '123456', '9876543210', '123 Main Street, City');

INSERT INTO appointments (first_name, last_name, gender, email, doctor_name, appointment_date, contact_number, address, disease_description, status) VALUES 
('John', 'Doe', 'Male', 'john@example.com', 'Dr. Prakash', '2025-03-15', '9876543210', '123 Main Street, City', 'Heart Pain', 'Booked');

INSERT INTO feedback (name, contact_number, email, feedback) VALUES 
('John Doe', '9876543210', 'john@example.com', 'Excellent service!');

INSERT INTO contact (name, email, phone_number, message) VALUES 
('Alice Johnson', 'alice@example.com', '9876543211', 'I have a query about your services.');