<?php
require_once '../includes/config.php';

echo "<div style='font-family: monospace; padding: 20px; line-height: 1.5;'>";
echo "<h1>Checking and Updating Database Schema...</h1>";

try {
    echo "Checking 'users' table columns...<br>";
    $columns = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    
    // 1. Gender
    if (!in_array('gender', $columns)) {
        echo "Adding 'gender' column... ";
        $pdo->exec("ALTER TABLE users ADD COLUMN gender enum('male','female') DEFAULT NULL");
        echo "<span style='color: green;'>DONE</span><br>";
    }

    // 2. Date of Birth
    if (!in_array('date_of_birth', $columns)) {
        echo "Adding 'date_of_birth' column... ";
        $pdo->exec("ALTER TABLE users ADD COLUMN date_of_birth date DEFAULT NULL");
        echo "<span style='color: green;'>DONE</span><br>";
    }

    // 3. Image
    if (!in_array('image', $columns)) {
        echo "Adding 'image' column... ";
        $pdo->exec("ALTER TABLE users ADD COLUMN image varchar(255) DEFAULT 'default_user.png'");
        echo "<span style='color: green;'>DONE</span><br>";
    }

    // 4. Remember Token (Now safe to add)
    if (!in_array('remember_token', $columns)) {
        echo "Adding 'remember_token' column... ";
        $pdo->exec("ALTER TABLE users ADD COLUMN remember_token varchar(255) DEFAULT NULL");
        echo "<span style='color: green;'>DONE</span><br>";
    } else {
        echo "'remember_token' already exists.<br>";
    }


    // 5. Messages Table
    echo "<br>Checking 'messages' table...<br>";
    $tables = $pdo->query("SHOW TABLES LIKE 'messages'")->fetchAll();
    if (count($tables) == 0) {
        echo "Creating 'messages' table... ";
        $sql = "CREATE TABLE IF NOT EXISTS `messages` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(100) NOT NULL,
          `email` varchar(100) NOT NULL,
          `subject` varchar(255) NOT NULL,
          `message` text NOT NULL,
          `created_at` timestamp DEFAULT current_timestamp(),
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
        $pdo->exec($sql);
        echo "<span style='color: green;'>DONE</span><br>";
    } else {
        echo "'messages' table already exists.<br>";
    }

    echo "<hr><h2 style='color: green;'>Database Update Completed Successfully!</h2>";
    echo "<p>You can now try logging out or using the contact form again.</p>";
    echo "<a href='index.php' style='display: inline-block; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";

} catch (PDOException $e) {
    echo "<hr><h2 style='color: red;'>Error: " . $e->getMessage() . "</h2>";
}
echo "</div>";
?>
