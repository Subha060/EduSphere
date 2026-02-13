<?php
require_once 'db.php';

echo "<h2>EduSphere Database Seeder</h2>";

// --- Seed Courses ---
$courses = [
    ['Computer Science Engineering', 'CSE101', '4 Years', 5000, 'A comprehensive program covering algorithms, data structures, and software engineering.'],
    ['Mechanical Engineering', 'ME101', '4 Years', 4800, 'Study of mechanics, thermodynamics, and robotics.'],
    ['Electrical Engineering', 'EE101', '4 Years', 4800, 'Focus on circuits, power systems, and electronics.'],
    ['Civil Engineering', 'CE101', '4 Years', 4700, 'Design and construction of infrastructure projects.'],
    ['Business Administration', 'MBA101', '2 Years', 6000, 'Master business strategies, management, and finance.'],
    ['Data Science', 'DS201', '2 Years', 5500, 'Advanced analytics, machine learning, and big data technologies.'],
    ['Artificial Intelligence', 'AI202', '2 Years', 5800, 'Specialized course in AI, neural networks, and deep learning.'],
    ['Biotechnology', 'BT101', '4 Years', 5200, 'Intersection of biology and technology for medical advancements.'],
    ['Psychology', 'PSY101', '3 Years', 3500, 'Study of human behavior and mental processes.'],
    ['Economics', 'ECO101', '3 Years', 3600, 'Analysis of production, distribution, and consumption of goods.'],
    ['Graphic Design', 'GD101', '1 Year', 2000, 'Learn visual communication and design software.'],
    ['Digital Marketing', 'DM101', '6 Months', 1500, 'Master SEO, social media, and online advertising.'],
    ['Cyber Security', 'CYS101', '2 Years', 5600, 'Protect systems and networks from digital attacks.'],
    ['Architecture', 'ARCH101', '5 Years', 6500, 'The art and science of designing buildings and structures.'],
    ['Journalism', 'JRN101', '3 Years', 3200, 'Reporting, writing, and editing news for various media.'],
    ['Law', 'LLB101', '3 Years', 4000, 'Study of legal systems, rights, and justice.'],
    ['Medicine', 'MBBS101', '5 Years', 12000, 'Training to become a medical doctor.'],
    ['Nursing', 'NUR101', '4 Years', 4000, 'Healthcare profession focused on patient care.'],
    ['Pharmacy', 'PHARM101', '4 Years', 4200, 'Science of preparing and dispensing medical drugs.'],
    ['Fine Arts', 'BFA101', '3 Years', 3000, 'Creative visual arts including painting, sculpture, and photography.']
];

echo "Seeding Courses...<br>";
$count = 0;
foreach ($courses as $course) {
    // Check if exists
    $stmt = $pdo->prepare("SELECT id FROM courses WHERE course_code = ?");
    $stmt->execute([$course[1]]);
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO courses (title, course_code, duration, fees, description) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute($course)) {
            $count++;
        }
    }
}
echo "Added $count new courses.<br>";

// --- Seed Users (Admin) ---
echo "Seeding Admin User...<br>";
$admin_email = 'admin@edusphere.com';
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$admin_email]);
if ($stmt->rowCount() == 0) {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES ('System Admin', ?, ?, 'admin')");
    $stmt->execute([$admin_email, $password]);
    echo "Admin created (admin@edusphere.com / admin123)<br>";
} else {
    echo "Admin already exists.<br>";
}

echo "<h3>Seeding Completed Successfully!</h3>";
echo "<a href='../index.php'>Go to Home</a>";
?>