<?php
/**
 * تنظيف المدخلات لمنع هجمات XSS
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * إعادة التوجيه إلى صفحة أخرى
 */
function redirect($url) {
    if (!headers_sent()) {
        header("Location: $url");
        exit;
    } else {
        echo '<script>window.location.href="' . $url . '";</script>';
        exit;
    }
}

require_once 'lang.php';

/**
 * نظام العملات والتحويل
 */
$currencies = [
    'SAR' => ['symbol' => 'ر.س', 'rate' => 1, 'symbol_en' => 'SAR'],
    'USD' => ['symbol' => '$', 'rate' => 0.27, 'symbol_en' => '$']
];

// تم نقل منطق تبديل العملة إلى lang.php لضمان توحيد إعادة التوجيه

/**
 * تنسيق السعر مع العملة والتحويل التلقائي
 */
function formatPrice($price) {
    global $currencies, $current_lang;
    $selected_currency = $_SESSION['currency'] ?? 'SAR';
    $currency_data = $currencies[$selected_currency];
    
    // تحويل السعر بناءً على العملة
    $converted_price = $price * $currency_data['rate'];
    
    $symbol = ($current_lang == 'en') ? $currency_data['symbol_en'] : $currency_data['symbol'];
    
    if ($current_lang == 'en') {
        return $symbol . number_format((float)$converted_price, 2);
    }
    return number_format((float)$converted_price, 2) . ' ' . $symbol;
}

/**
 * عرض رسالة تنبيه للمستخدم (فلاش مسج)
 */
function setFlashMessage($type, $message) {
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * عرض رسائل التنبيه المخزنة
 */
function displayFlashMessages() {
    if (isset($_SESSION['flash'])) {
        foreach ($_SESSION['flash'] as $msg) {
            $class = ($msg['type'] == 'success') ? 'alert-success' : 'alert-danger';
            echo '<div class="alert ' . $class . '">' . htmlspecialchars($msg['message']) . '</div>';
        }
        unset($_SESSION['flash']);
    }
}
?>
