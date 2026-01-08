<?php
require_once '../includes/config.php';

try {
    echo "<h1>Testing Order Insert</h1>";
    
    // Simulate data
    $user_id = 1; // Assuming user 1 exists, or we can fetch one
    $total = 100.00;
    $address = "Test Address";
    $payment = "cod";
    
    echo "Attempting insert...<br>";
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$user_id, $total, $address, $payment]);
    
    if ($result) {
        echo "Insert SUCCESS! Last ID: " . $pdo->lastInsertId();
    } else {
        echo "Insert FAILED (No exception, but false result).";
        print_r($stmt->errorInfo());
    }
    
} catch (PDOException $e) {
    echo "Insert Exception: " . $e->getMessage();
}
?>
