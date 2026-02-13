<?php
require_once 'db.php';

echo "<h2>Updating Course Data...</h2>";

try {
    // 1. Update Fees (Multiply by 80 to convert approx $ to ₹, or just set standard values)
    // Let's set realistic Indian fees: 
    // B.Tech/CS: ~1,50,000
    // MBA: ~2,00,000
    // Ba/BSc: ~50,000

    // Fetch all courses
    $stmt = $pdo->query("SELECT id, title FROM courses");
    $courses = $stmt->fetchAll();

    foreach ($courses as $course) {
        $title = $course['title'];
        $new_fee = 50000; // Default
        $thumbnail = "https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&q=80"; // Default

        // Logic for specific courses
        if (stripos($title, 'Computer') !== false || stripos($title, 'Tech') !== false || stripos($title, 'Software') !== false) {
            $new_fee = 120000;
            $thumbnail = "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&q=80"; // Laptop/Coding
        } elseif (stripos($title, 'Business') !== false || stripos($title, 'Management') !== false || stripos($title, 'MBA') !== false) {
            $new_fee = 250000;
            $thumbnail = "https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=600&q=80"; // Business meeting
        } elseif (stripos($title, 'Data') !== false || stripos($title, 'AI') !== false) {
            $new_fee = 150000;
            $thumbnail = "https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&q=80"; // Data/Charts
        } elseif (stripos($title, 'Arts') !== false || stripos($title, 'Design') !== false) {
            $new_fee = 80000;
            $thumbnail = "https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=600&q=80"; // Painting/Art
        } elseif (stripos($title, 'Mechanical') !== false || stripos($title, 'Electrical') !== false || stripos($title, 'Civil') !== false) {
            $new_fee = 110000;
            $thumbnail = "https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600&q=80"; // Engineering
        } elseif (stripos($title, 'Medical') !== false || stripos($title, 'Health') !== false) {
            $new_fee = 500000;
            $thumbnail = "https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=600&q=80"; // Medical
        }

        // Randomize slightly so they aren't all identical
        $new_fee += rand(0, 5000);

        // Update
        $update = $pdo->prepare("UPDATE courses SET fees = ?, thumbnail = ? WHERE id = ?");
        $update->execute([$new_fee, $thumbnail, $course['id']]);

        echo "Updated '{$title}': Fees = ₹{$new_fee}, Image Set.<br>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

echo "<h3>Update Complete!</h3><a href='../pages/courses.php'>View Courses</a>";
?>