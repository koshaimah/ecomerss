<?php
require_once '../includes/config.php';

echo "<h1>فحص المستخدمين في قاعدة البيانات</h1>";

try {
    $stmt = $pdo->query("SELECT id, full_name, email, role, created_at FROM users");
    $users = $stmt->fetchAll();

    if (count($users) > 0) {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #eee;'><th>ID</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الصلاحية</th><th>تاريخ التسجيل</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['full_name'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . $user['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<h2 style='color: red;'>لا يوجد أي مستخدمين في قاعدة البيانات!</h2>";
        echo "<p>تأكد من تشغيل ملف <code><a href='create_admin.php'>create_admin.php</a></code> أولاً.</p>";
    }
} catch (PDOException $e) {
    echo "خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage();
}
?>
