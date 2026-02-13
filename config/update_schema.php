<?php
require_once 'db.php';

echo "<h2>Updating Database Schema...</h2>";

try {
    // Add faculty_id to courses table
    $sql = "ALTER TABLE courses ADD COLUMN faculty_id INT NULL AFTER id";
    $pdo->exec($sql);
    echo "Added column 'faculty_id' to 'courses' table.<br>";
} catch (PDOException $e) {
    echo "Column 'faculty_id' likely already exists or error: " . $e->getMessage() . "<br>";
}

echo "<h3>Schema Update Complete!</h3><a href='../index.php'>Go Home</a>";
?>