<?php
require_once __DIR__ . '/db.php';

$email = 'admin@edusphere.com';
$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    if ($stmt->execute([$hashed, $email])) {
        echo "Password for '$email' has been RESET to '$password'.\n";
    } else {
        echo "Failed to reset password.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>