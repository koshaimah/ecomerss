<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        setFlashMessage('error', __('passwords_dont_match'));
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            setFlashMessage('error', __('email_exists'));
        } else {
            // Register
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'customer')");
            try {
                $stmt->execute([$full_name, $email, $hashed_password]);
                loginUser($email, $password); // Log in directly
                redirect('index.php');
            } catch (PDOException $e) {
                setFlashMessage('error', __('registration_error'));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('create_account'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Tajawal', sans-serif; }
        .auth-container { display: flex; height: 100vh; overflow: hidden; background: #fff; }
        
        /* Form Side */
        .auth-form-side { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            padding: 4rem; 
            background: #fff; 
            overflow-y: auto;
            max-width: 600px;
        }

        /* Image Side */
        .auth-image-side { 
            flex: 1.5; 
            background: #edf2f7; /* Light gray/blue similar to reference */
            position: relative; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
        }
        .auth-image-side img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.1));
            transition: transform 0.5s ease;
        }
        .auth-image-side:hover img {
            transform: scale(1.02);
        }

        /* Custom Inputs */
        .auth-header { margin-bottom: 3rem; }
        .auth-header h1 { font-size: 2.5rem; font-weight: 800; color: #1a202c; margin-bottom: 0.5rem; }
        .auth-header p { color: #718096; }

        .auth-form-group { margin-bottom: 2rem; position: relative; }
        
        .auth-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .auth-input {
            width: 100%;
            padding: 0.75rem 0;
            border: none;
            border-bottom: 2px solid #e2e8f0;
            background: transparent;
            font-size: 1rem;
            color: #2d3748;
            border-radius: 0;
            transition: all 0.3s ease;
        }
        
        .auth-input:focus {
            outline: none;
            border-bottom-color: hsl(var(--primary));
        }

        .auth-input::placeholder { color: #cbd5e0; }

        .auth-btn {
            background: hsl(var(--primary));
            color: white;
            width: 100%;
            padding: 1rem;
            border-radius: 6px;
            font-weight: bold;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
            margin-top: 1rem;
        }
        .auth-btn:hover { opacity: 0.9; }

        .auth-footer { margin-top: 2rem; font-size: 0.9rem; color: #718096; }
        .auth-footer a { color: hsl(var(--primary)); font-weight: bold; }

        @media (max-width: 768px) {
            .auth-image-side { display: none; }
            .auth-form-side { padding: 2rem; max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="auth-container" style="<?php echo $current_lang == 'en' ? 'flex-direction: row-reverse;' : ''; ?>">
        
        <!-- Image Side -->
        <div class="auth-image-side">
            <img src="../assets/images/mob.png" alt="Shopping Illustration">
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <div class="auth-header">
                <h1><?php echo __('register_title'); ?></h1>
                <p><?php echo __('register_subtitle'); ?></p>
            </div>

            <?php displayFlashMessages(); ?>

            <form method="POST">
                <div class="auth-form-group">
                    <label class="auth-label"><?php echo __('full_name'); ?></label>
                    <input type="text" name="full_name" class="auth-input" placeholder="<?php echo __('full_name_placeholder'); ?>" required>
                </div>

                <div class="auth-form-group">
                    <label class="auth-label"><?php echo __('email'); ?></label>
                    <input type="email" name="email" class="auth-input" placeholder="name@example.com" required>
                </div>

                <div class="auth-form-group">
                    <label class="auth-label"><?php echo __('password'); ?></label>
                    <input type="password" name="password" class="auth-input" placeholder="••••••••" required>
                </div>
                
                <div class="auth-form-group">
                    <label class="auth-label"><?php echo __('confirm_password'); ?></label>
                    <input type="password" name="confirm_password" class="auth-input" placeholder="••••••••" required>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #718096; cursor: pointer;">
                        <input type="checkbox" required>
                        <span><?php echo __('agree_terms'); ?></span>
                    </label>
                </div>

                <button type="submit" class="auth-btn">
                    <?php echo __('create_account'); ?>
                </button>

                <div class="auth-footer">
                    <?php echo __('already_have_account'); ?> <a href="login.php"><?php echo __('login'); ?></a>
                </div>
            </form>
        </div>
         
    </div>

</body>
</html>
