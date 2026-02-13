<?php
require_once __DIR__ . '/../../config/db.php';

// Fetch all payments with their status
$stmt = $pdo->query("SELECT transaction_id, status, amount, created_at FROM payments ORDER BY created_at DESC LIMIT 20");
$payments = $stmt->fetchAll();

echo "<h2>Payment Status Debug</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Transaction ID</th><th>Status (raw)</th><th>Amount</th><th>Date</th></tr>";

foreach ($payments as $p) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($p['transaction_id']) . "</td>";
    echo "<td><strong>" . htmlspecialchars($p['status']) . "</strong> (length: " . strlen($p['status']) . ")</td>";
    echo "<td>₹" . number_format($p['amount'], 2) . "</td>";
    echo "<td>" . htmlspecialchars($p['created_at']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>