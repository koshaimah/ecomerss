<?php
// Script to fix database columns for multilingual support
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ecommerce';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Checking products table...<br>";
    $stmt = $pdo->query("DESC products");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('name_en', $columns)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN name_en VARCHAR(255) AFTER name");
        echo "Added 'name_en' to products.<br>";
    } else {
        echo "'name_en' already exists in products.<br>";
    }

    if (!in_array('description_en', $columns)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN description_en TEXT AFTER description");
        echo "Added 'description_en' to products.<br>";
    } else {
        echo "'description_en' already exists in products.<br>";
    }

    echo "<br>Checking categories table...<br>";
    $stmt = $pdo->query("DESC categories");
    $columns_cat = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('name_en', $columns_cat)) {
        $pdo->exec("ALTER TABLE categories ADD COLUMN name_en VARCHAR(255) AFTER name");
        echo "Added 'name_en' to categories.<br>";
    } else {
        echo "'name_en' already exists in categories.<br>";
    }

    echo "<h2>Success! Database is now ready for multi-language products.</h2>";
    echo "<p>Please return to the admin panel and try adding the product again.</p>";

} catch (PDOException $e) {
    echo "<h2>Error</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>
