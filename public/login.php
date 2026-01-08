<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']); // Check checkbox
    
    if (loginUser($email, $password, $remember)) { // Pass remember flag
        if (isAdmin()) {
            redirect('../admin/dashboard.php');
        } else {
            redirect('index.php');
        }
    } else {
        setFlashMessage('error', __('login_error'));
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('login'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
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
            max-width: 800px;
        }

        /* Image Side */
        .auth-image-side { 
            flex: 1.5; 
            background: #edf2f7; 
            position: relative; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
        }
        .auth-image-side img {
            max-width: 60%;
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
        
        <!-- Form Side -->
        <div class="auth-form-side">
            <div class="auth-header">
                <h1><?php echo __('login_welcome'); ?></h1>
                <p><?php echo __('login_subtitle'); ?></p>
            </div>

            <?php displayFlashMessages(); ?>

            <form method="POST">
                
                <div class="auth-form-group">
                    <label class="auth-label"><?php echo __('email'); ?></label>
                    <input type="email" name="email" class="auth-input" placeholder="name@example.com" required>
                </div>

                <div class="auth-form-group">
                    <label class="auth-label"><?php echo __('password'); ?></label>
                    <input type="password" name="password" class="auth-input" placeholder="••••••••" required>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; gap: 1rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #718096; cursor: pointer;">
                        <input type="checkbox" name="remember">
                        <span><?php echo __('remember_me'); ?></span>
                    </label>
                    <a href="#" style="font-size: 0.9rem; color: hsl(var(--primary)); font-weight: bold;"><?php echo __('forgot_password'); ?></a>
                </div>

                <button type="submit" class="auth-btn">
                    <?php echo __('login_btn'); ?>
                </button>

                <div class="auth-footer">
                    <?php echo __('no_account'); ?> <a href="register.php"><?php echo __('create_account'); ?></a>
                </div>
            </form>
        </div>
         <!-- Image Side -->
        <div class="auth-image-side">
            <img src="../assets/images/mob.png" alt="Login Illustration">
        </div>

    </div>

</body>
</html>
