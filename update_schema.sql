-- SQL Updates to support new features
-- Run this in phpMyAdmin to update your existing database

-- 1. Create Colleges table
CREATE TABLE IF NOT EXISTS colleges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    college_name VARCHAR(100) UNIQUE NOT NULL
);

-- Insert some default colleges for WMSU (you can modify this later)
INSERT IGNORE INTO colleges (college_name) VALUES 
('College of Computing Studies (CCS)'),
('College of Engineering (CE)'),
('College of Nursing (CN)'),
('College of Teacher Education (CTE)'),
('College of Liberal Arts (CLA)'),
('College of Science and Mathematics (CSM)');

-- 2. Update Users table
ALTER TABLE users 
ADD COLUMN college_id INT NULL AFTER email,
ADD CONSTRAINT fk_user_college FOREIGN KEY (college_id) REFERENCES colleges(id) ON DELETE SET NULL,
ADD COLUMN is_verified TINYINT(1) DEFAULT 0 AFTER role,
ADD COLUMN verification_code VARCHAR(10) NULL AFTER is_verified;

-- (Optional) Automatically verify existing accounts
UPDATE users SET is_verified = 1;

-- 3. Update Elections table
ALTER TABLE elections
ADD COLUMN college_id INT NULL AFTER id,
ADD CONSTRAINT fk_election_college FOREIGN KEY (college_id) REFERENCES colleges(id) ON DELETE SET NULL,
ADD COLUMN academic_year VARCHAR(20) NULL AFTER end_date,
ADD COLUMN semester VARCHAR(20) NULL AFTER academic_year;

-- 4. Update Elections status ENUM
ALTER TABLE elections 
MODIFY COLUMN status ENUM('upcoming', 'active', 'ended', 'archived') DEFAULT 'upcoming';
