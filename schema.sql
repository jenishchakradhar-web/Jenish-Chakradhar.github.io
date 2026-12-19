-- Run once in phpMyAdmin (SQL tab) on your own database.

CREATE TABLE IF NOT EXISTS courses (
    CourseID          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    CourseTitle       VARCHAR(150) NOT NULL,
    CourseDescription VARCHAR(500) NULL,
    CourseCategory    VARCHAR(100) NULL,
    CourseImage       VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If you already created the table without an image column:
-- ALTER TABLE courses ADD CourseImage VARCHAR(255) NULL;

-- The three courses from your Week 2 array (images can be added with Edit):
INSERT INTO courses (CourseTitle, CourseDescription, CourseCategory) VALUES
('HTML Basics', 'Learn how to build web pages.', 'Web Development'),
('Introduction to CSS', 'Add colors, fonts, and layouts.', 'Web Design'),
('Beginner JavaScript', 'Make your pages interactive.', 'Programming');

-- Week 5: user accounts. Passwords are stored as password_hash() hashes.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
