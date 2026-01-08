<?php
require_once '../includes/config.php';

// بيانات المدير
$email = 'admin@shop.com';
$password = 'password123';
$name = 'مدير النظام';

// تشفير كلمة المرور
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // التحقق مما إذا كان البريد الإلكتروني موجوداً
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        // التعديل: تحديث الصلاحية إلى مدير إذا كان الحساب موجوداً
        $updateStmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE email = ?");
        $updateStmt->execute([$email]);

        echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px; direction: rtl;'>";
        echo '<h2 style="color: green;">تم ترقية الحساب الموجود إلى مدير!</h2>';
        echo "<p>الحساب <b>$email</b> أصبح الآن مديراً.</p>";
        echo "<p>يرجى تسجيل الخروج والدخول مجدداً لتفعيل الصلاحيات.</p>";
        echo "<br><a href='logout.php'>تسجيل الخروج</a>";
        echo "</div>";
    } else {
        // إنشاء الحساب
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$name, $email, $hash]);

        echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px; direction: rtl;'>";
        echo '<h2 style="color: green;">تم إنشاء حساب المدير بنجاح!</h2>';
        echo "<p>البيانات للدخول:</p>";
        echo "<p>البريد الإلكتروني: <b>$email</b></p>";
        echo "<p>كلمة المرور: <b>$password</b></p>";
        echo "<br><a href='login.php'>الذهاب لصفحة الدخول</a>";
        echo "</div>";
    }

} catch (PDOException $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
?>
