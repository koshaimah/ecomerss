<?php
// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // غير هذا إذا كان مختلفاً
define('DB_PASS', '');         // غير هذا إذا كان لديك كلمة مرور
define('DB_NAME', 'ecommerce'); // تأكد من إنشاء قاعدة بيانات بهذا الاسم

try {
    // إنشاء اتصال PDO
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    
    // إعدادات الخطأ - إظهار الاستثناءات عند حدوث خطأ
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // إعدادات جلب البيانات - مصفوفة ترابطية بشكل افتراضي
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // تعطيل محاكاة التحضير (لأمان أعلى)
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch(PDOException $e) {
    // في حالة فشل الاتصال
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>
