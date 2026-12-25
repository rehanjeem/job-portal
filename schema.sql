CREATE DATABASE IF NOT EXISTS demo_jobs CHARACTER SET utf8mb4;
USE demo_jobs;
CREATE TABLE IF NOT EXISTS admins (username VARCHAR(50) PRIMARY KEY, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS jobs (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, location VARCHAR(100) NOT NULL, description TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS applications (id INT AUTO_INCREMENT PRIMARY KEY, job_id INT NOT NULL, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE);
INSERT IGNORE INTO jobs (id, title, location, description) VALUES
(1,'PHP Developer','Remote (Europe)','Maintain and extend a PHP and MySQL web application.'),(2,'Data Analyst Intern','Berlin / Remote','Prepare weekly reports with Python and pandas.'),(3,'Project Coordinator','Amsterdam','Coordinate tasks between clients and developers.')
