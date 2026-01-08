<?php
require_once '../includes/config.php';

// Enable error reporting for this script
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>DB Schema Debug</title><style>body{font-family: monospace; padding: 2rem;} table{border-collapse: collapse; width: 100%; margin-bottom: 2rem;} th, td{border: 1px solid #ccc; padding: 8px; text-align: left;} th{background: #f4f4f4;} .success{color: green;} .error{color: red;}</style></head><body>";

echo "<h1>Database Schema Debugger</h1>";

try {
    // Check Tables
    $tables = ['users', 'products', 'orders', 'order_items', 'cart', 'messages'];
    
    foreach ($tables as $table) {
        echo "<h2>Table: $table</h2>";
        
        // Check if table exists
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() == 0) {
            echo "<p class='error'>❌ Table '$table' does NOT exist!</p>";
            continue;
        } else {
            echo "<p class='success'>✅ Table '$table' exists.</p>";
        }

        // Show Columns
        echo "<table><thead><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr></thead><tbody>";
        $columns = $pdo->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($col['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($col['Default'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($col['Extra']) . "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    }

} catch (PDOException $e) {
    echo "<h2 class='error'>Database Connection Error: " . $e->getMessage() . "</h2>";
}

echo "</body></html>";
?>
