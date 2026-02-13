<?php
require_once 'config/db.php';

echo "<h2>Updating Course Images...</h2>";

// 1. Array of default high-quality course images (Unsplash/Pexels URLs or local placeholders)
// Using solid placeholders or generic tech images for now if we don't have local assets.
// Ideally, we'd use local assets, but for a quick fix, let's use reliable placeholder services or just assume we have some.
// Let's use specific keyword-based images from Unsplash or similar if enabled, but for stability, 
// let's use a robust placeholder or just a set of specific images.
// Actually, let's use a visually pleasing placeholder service that supports keywords.
$images = [
    'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=800&q=80', // Coding/Education
    'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&q=80', // Code screen
    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&q=80', // Digital
    'https://images.unsplash.com/photo-1504384308090-c54be38550dd?w=800&q=80', // Building/Structure
    'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&q=80', // Team
    'https://images.unsplash.com/photo-1531297461136-82lw8m93b21?w=800&q=80'  // Tech
];

try {
    // 2. Fetch all courses
    $stmt = $pdo->query("SELECT id, title, thumbnail FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $count = 0;
    foreach ($courses as $index => $course) {
        // Assign an image if missing or empty
        if (empty($course['thumbnail'])) {
            // Pick an image based on index to ensure variety but consistency
            $imgUrl = $images[$index % count($images)];

            $updateStmt = $pdo->prepare("UPDATE courses SET thumbnail = ? WHERE id = ?");
            $updateStmt->execute([$imgUrl, $course['id']]);

            echo "Updated Course: " . htmlspecialchars($course['title']) . " with image.<br>";
            $count++;
        }
    }

    echo "<hr><h3>Done! Updated $count courses.</h3>";
    echo "<p><a href='pages/courses.php'>View Courses</a></p>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>