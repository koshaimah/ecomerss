<?php
require_once 'includes/config.php';

try {
    // Check if products columns exist
    $columns = $pdo->query("DESC products")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('name_en', $columns)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN name_en VARCHAR(255) AFTER name");
        echo "Added 'name_en' to products.<br>";
    }
    
    if (!in_array('description_en', $columns)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN description_en TEXT AFTER description");
        echo "Added 'description_en' to products.<br>";
    }

    // Check if categories columns exist
    $columns_cat = $pdo->query("DESC categories")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('name_en', $columns_cat)) {
        $pdo->exec("ALTER TABLE categories ADD COLUMN name_en VARCHAR(255) AFTER name");
        echo "Added 'name_en' to categories.<br>";
    }

    echo "<h1>Migration Finished Successfully!</h1>";
} catch (PDOException $e) {
    echo "<h1>Migration Failed</h1>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>
