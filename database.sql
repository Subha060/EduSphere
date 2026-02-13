CREATE DATABASE IF NOT EXISTS edusphere_db;
USE edusphere_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'faculty', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    course_code VARCHAR(50) UNIQUE,
    duration VARCHAR(50),
    fees DECIMAL(10, 2) NOT NULL,
    thumbnail VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Applications Table
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Payments Table (New)
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id VARCHAR(100) NOT NULL UNIQUE,
    amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'completed',
    user_id INT NOT NULL,
    course_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
);

-- Contact Messages Table (New)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Admin User (Password: admin123)
-- Hash generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT IGNORE INTO users (full_name, email, password, role) VALUES 
('System Admin', 'admin@edusphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Seed Courses
INSERT INTO courses (title, description, course_code, duration, fees, thumbnail) VALUES 
('Full Stack Web Development', 'Master HTML, CSS, JS, PHP, and MySQL. Build real-world projects.', 'WEB101', '6 Months', 45000.00, 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=800&q=80'),
('Data Science with Python', 'Learn to analyze data, create visualizations, and build ML models.', 'DS202', '4 Months', 55000.00, 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80'),
('Digital Marketing Mastery', 'Become a digital marketing expert. SEO, SEM, SMM, and Email Marketing.', 'DM303', '3 Months', 30000.00, 'https://images.unsplash.com/photo-1532619675605-1ede6c2ed2b7?w=800&q=80'),
('UI/UX Design Fundamentals', 'Design beautiful and user-friendly interfaces using Figma and Adobe XD.', 'UX404', '3 Months', 35000.00, 'https://images.unsplash.com/photo-1586717791821-3f44a5638d48?w=800&q=80'),
('Cyber Security Essentials', 'Protect systems and networks from cyber threats. Ethical Hacking basics.', 'CS505', '5 Months', 60000.00, 'https://images.unsplash.com/photo-1563206767-5b1d97289374?w=800&q=80');

