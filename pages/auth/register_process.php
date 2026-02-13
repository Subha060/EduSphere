<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        header("Location: register.php?error=Invalid CSRF Token");
        exit();
    }

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        die("Please fill all fields.");
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header("Location: register.php?error=Email already registered");
        exit();
    }

    // Hash Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert User
    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'student')");
        if ($stmt->execute([$full_name, $email, $hashed_password])) {
            header("Location: login.php?success=Registration successful! Please login.");
            exit();
        } else {
            header("Location: register.php?error=Registration failed");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: register.php?error=Database error: " . $e->getMessage());
        exit();
    }
}
?>