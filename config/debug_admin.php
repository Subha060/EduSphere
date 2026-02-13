<?php
require_once __DIR__ . '/db.php';
session_start();

echo "\n--- DEBUG START ---\n";
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute(['admin@edusphere.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "User Found:\n";
        print_r($user);

        echo "\nPassword Verification:\n";
        if (password_verify('admin123', $user['password'])) {
            echo "MATCH: Password 'admin123' is correct.\n";
        } else {
            echo "mismatch: Password 'admin123' is INCORRECT.\n";
        }
    } else {
        echo "User 'admin@edusphere.com' NOT FOUND.\n";
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
echo "--- DEBUG END ---\n";