CREATE DATABASE IF NOT EXISTS vaxcare_db;
USE vaxcare_db;

CREATE TABLE IF NOT EXISTS parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    city VARCHAR(60) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS children (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    child_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS vaccines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    prevents VARCHAR(255) NOT NULL,
    recommended_age VARCHAR(60) NOT NULL,
    age_days INT NOT NULL DEFAULT 0,
    availability VARCHAR(30) NOT NULL DEFAULT 'Available'
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    child_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    hospital_name VARCHAR(150) NOT NULL,
    appointment_date DATE NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    FOREIGN KEY (vaccine_id) REFERENCES vaccines(id) ON DELETE CASCADE
);

INSERT INTO vaccines (name, prevents, recommended_age, age_days, availability) VALUES
('BCG', 'Tuberculosis', '0 days', 0, 'Available'),
('Hepatitis B (Birth)', 'Hepatitis B', '0 days', 0, 'Available'),
('OPV / IPV', 'Polio', '6 weeks', 42, 'Available'),
('Pentavalent', 'Diphtheria, Pertussis, Tetanus, Hepatitis B, Hib', '6 weeks', 42, 'Available'),
('Measles-Rubella', 'Measles & Rubella', '39 weeks', 273, 'Available'),
('DTaP Booster', 'Diphtheria, Tetanus, Pertussis', '1 year 6 months', 547, 'Available'),
('Pfizer-BioNTech COVID-19 Vaccine (Comirnaty)', 'COVID-19', '12 years', 4380, 'Available');
