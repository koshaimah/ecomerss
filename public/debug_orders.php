<?php
require_once '../includes/config.php';
require_once '../includes/auth.php'; // For session start

echo "<h1>Debug Orders</h1>";

if (isset($_SESSION['user_id'])) {
    echo "<p>Current Logged In User ID: " . $_SESSION['user_id'] . "</p>";
} else {
    echo "<p>User NOT logged in</p>";
}

try {
    // 1. Check total orders
    echo "<h2>All Orders in DB:</h2>";
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($orders) {
        echo "<table border='1' cellspacing='0' cellpadding='5'>";
        echo "<tr><th>ID</th><th>User ID</th><th>Total</th><th>Status</th><th>Created At</th></tr>";
        foreach ($orders as $o) {
            echo "<tr>";
            echo "<td>{$o['id']}</td>";
            echo "<td>{$o['user_id']}</td>";
            echo "<td>{$o['total_amount']}</td>";
            echo "<td>{$o['status']}</td>";
            echo "<td>{$o['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No orders found in table.</p>";
    }

    // 2. Check Order Items for the last order
    if ($orders) {
        $last_id = $orders[0]['id'];
        echo "<h2>Items for Order #$last_id</h2>";
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$last_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($items) {
             echo "<table border='1' cellspacing='0' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Product ID</th><th>Qty</th><th>Price</th></tr>";
            foreach ($items as $i) {
                echo "<tr>";
                echo "<td>{$i['id']}</td>";
                echo "<td>{$i['product_id']}</td>";
                echo "<td>{$i['quantity']}</td>";
                echo "<td>{$i['price']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No items found for this order!</p>";
        }
    }

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>
