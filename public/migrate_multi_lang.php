<?php
require_once '../includes/config.php';

try {
    // تحديث جدول الفئات
    $pdo->exec("ALTER TABLE categories ADD COLUMN name_en VARCHAR(100) AFTER name");
    $pdo->exec("ALTER TABLE categories ADD COLUMN description_en TEXT AFTER description");

    // تحديث جدول المنتجات
    $pdo->exec("ALTER TABLE products ADD COLUMN name_en VARCHAR(255) AFTER name");
    $pdo->exec("ALTER TABLE products ADD COLUMN description_en TEXT AFTER description");

    echo "Success: Database schema updated for multi-language support.<br>";

    // إضافة بعض البيانات التجريبية للمنتجات الموجودة
    $pdo->exec("UPDATE categories SET name_en = 'Electronics', description_en = 'Smartphones, Tablets and more' WHERE name LIKE '%إلكترونيات%'");
    $pdo->exec("UPDATE products SET name_en = CONCAT(name, ' EN'), description_en = CONCAT(description, ' Translation Placeholder') WHERE name_en IS NULL");

    echo "Success: Existing data updated with placeholders.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
