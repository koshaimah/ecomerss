<?php
// بدء الجلسة إذا لم تكن قد بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

/**
 * تسجيل دخول المستخدم
 * @param string $email البريد الإلكتروني
 * @param string $password كلمة المرور
 * @param boolean $remember هل يريد المستخدم "تذكرني"؟
 * @return boolean نجاح أو فشل
 */
function loginUser($email, $password, $remember = false) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_image'] = $user['image']; // Needed for profile avatar
        $_SESSION['logged_in'] = true;

        // Remember Me Cookie
        if ($remember) {
            $token = bin2hex(random_bytes(32)); // Random token
            $hashedToken = password_hash($token, PASSWORD_DEFAULT); // Hash it for DB

            // Store hashed token in DB
            $updateStmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            $updateStmt->execute([$hashedToken, $user['id']]);

            // Set cookie with User ID + Raw Token (Separated by :)
            $cookieValue = base64_encode($user['id'] . ':' . $token);
            setcookie('remember_me', $cookieValue, time() + (86400 * 30), "/", "", false, true); // 30 Days, HttpOnly
        }

        return true;
    }
    return false;
}

/**
 * التحقق تلقائياً من الكوكيز (تذكرني)
 */
function checkRememberMe() {
    global $pdo;

    // IF not logged in AND cookie exists
    if (!isset($_SESSION['logged_in']) && isset($_COOKIE['remember_me'])) {
        
        list($user_id, $token) = explode(':', base64_decode($_COOKIE['remember_me']));

        if ($user_id && $token) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();

            if ($user && $user['remember_token']) {
                if (password_verify($token, $user['remember_token'])) {
                     // Valid login, restore session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_image'] = $user['image'];
                    $_SESSION['logged_in'] = true;
                }
            }
        }
    }
}

// Auto-check on include (except for logout page ideally, but lightweight check is okay)
checkRememberMe();


/**
 * التحقق مما إذا كان المستخدم مسجل الدخول
 */
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * التحقق مما إذا كان المستخدم مديراً
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * طلب تسجيل الدخول (حماية الصفحات)
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../public/login.php');
        exit;
    }
}

/**
 * طلب صلاحيات المدير (حماية لوحة التحكم)
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ../public/index.php');
        exit;
    }
}

/**
 * الخروج من النظام
 */
function logoutUser() {
    global $pdo;

    // Clear DB token
    if (isset($_SESSION['user_id'])) {
         $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
         $stmt->execute([$_SESSION['user_id']]);
    }

    session_unset();
    session_destroy();

    // Kill cookie
    if (isset($_COOKIE['remember_me'])) {
        setcookie('remember_me', '', time() - 3600, '/');
    }
}
?>
