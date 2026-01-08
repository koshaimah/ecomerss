<?php
require_once '../includes/config.php';

// بيانات المدير
$email = 'admin@shop.com';
$password = 'password123';
$name = 'مدير النظام';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h1>إصلاح صلاحيات المدير (Force Admin)</h1>";

try {
    // 1. حذف المستخدم القديم إذا وجد (لإعادة إنشائه بشكل نظيف 100%)
    //    أو يمكننا التحديث، لكن الحذف والإنشاء أضمن للتجربة
    
    // سنقوم أولاً بالبحث عنه
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "<p>المستخدم موجود (ID: " . $user['id'] . ").<br>الدور الحالي: <strong>" . $user['role'] . "</strong></p>";
        
        // تحديث إجباري
        $update = $pdo->prepare("UPDATE users SET role = 'admin', password = ? WHERE email = ?");
        $update->execute([$hash, $email]);
        
        if ($update->rowCount() > 0) {
            echo "<p style='color: green;'>تم تحديث كلمة المرور والصلاحية بنجاح.</p>";
        } else {
            echo "<p style='color: orange;'>لم يتم تغيير أي بيانات (ربما هي صحيحة بالفعل).</p>";
        }
    } else {
        echo "<p>المستخدم غير موجود. جاري الإنشاء...</p>";
        $insert = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $insert->execute([$name, $email, $hash]);
        echo "<p style='color: green;'>تم إنشاء المستخدم بنجاح.</p>";
    }

    // التحقق النهائي
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);
    $finalUser = $check->fetch();

    echo "<hr>";
    echo "<h3>النتيجة النهائية (يجب أن تكون Role = admin):</h3>";
    echo "<pre>";
    print_r($finalUser);
    echo "</pre>";

    echo "<hr>";
    echo "<h2>الآن اتبع الخطوات التالية بحرفية:</h2>";
    echo "<ol>";
    echo "<li><a href='logout.php'><strong>اضغط هنا لتسجيل الخروج</strong></a> (مهم جداً!)</li>";
    echo "<li>سجل الدخول بـ: <b>$email</b> و <b>$password</b></li>";
    echo "</ol>";

} catch (PDOException $e) {
    echo "خطأ: " . $e->getMessage();
}
?>
