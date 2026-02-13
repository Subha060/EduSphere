<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL server without selecting a database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create the database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS edusphere_db");
    echo "Database 'edusphere_db' check/creation successful.\n";

    // Select the database
    $pdo->exec("USE edusphere_db");

    // Read the SQL file
    $sqlFile = __DIR__ . '/../database.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);

        // Execute the SQL commands
        $pdo->exec($sql);
        echo "Database schema imported successfully.\n";
    } else {
        echo "Error: database.sql file not found at $sqlFile\n";
    }

} catch (PDOException $e) {
    die("DB Setup Error: " . $e->getMessage() . "\n");
}
?>