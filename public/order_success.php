<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$order_id = intval($_GET['id']);
// Ideally verify order belongs to user, but for UI flow this is fine for now
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('index.php');
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('order_success_title'); ?> - <?php echo __('mystore'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .step-indicator { display: flex; justify-content: space-between; position: relative; margin-bottom: 3rem; }
        .step-indicator::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 2px; background: hsl(var(--border)); z-index: 1; transform: translateY(-50%); }
        .step { position: relative; z-index: 2; background: hsl(var(--background)); padding: 0 1rem; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-align: center; }
        .step-circle { width: 32px; height: 32px; border-radius: 50%; background: hsl(var(--muted)); color: hsl(var(--muted-foreground)); display: flex; align-items: center; justify-content: center; font-weight: bold; transition: all 0.3s; }
        .step.active .step-circle { background: hsl(var(--primary)); color: white; box-shadow: 0 0 0 4px hsla(var(--primary), 0.2); }
        .step.completed .step-circle { background: hsl(var(--success)); color: white; }
        .step-title { font-size: 0.85rem; font-weight: 500; color: hsl(var(--muted-foreground)); }
        .step.active .step-title { color: hsl(var(--primary)); font-weight: 700; }
        
        .success-animation { animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; opacity: 0; transform: scale(0.5); }
        @keyframes popIn { to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem; min-height: 70vh;">
        
        <!-- Steps -->
        <div class="max-w-2xl mx-auto step-indicator animate-slide-up">
            <div class="step completed">
                <div class="step-circle"><i data-lucide="check" size="16"></i></div>
                <div class="step-title"><?php echo __('step_cart'); ?></div>
            </div>
            <div class="step completed">
                 <div class="step-circle"><i data-lucide="check" size="16"></i></div>
                <div class="step-title"><?php echo __('step_shipping'); ?></div>
            </div>
             <div class="step active">
                <div class="step-circle"><i data-lucide="check" size="16"></i></div>
                <div class="step-title"><?php echo __('step_confirm'); ?></div>
            </div>
        </div>

        <div class="max-w-md mx-auto text-center success-animation" style="animation-delay: 0.2s;">
            <div class="w-24 h-24 bg-success/10 text-success rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="check-circle" class="w-12 h-12"></i>
            </div>
            
            <h1 class="text-3xl font-extrabold mb-2"><?php echo __('order_placed_thanks'); ?></h1>
            <p class="text-muted-foreground mb-8"><?php echo __('order_placed_desc'); ?></p>
            
            <div class="bg-card border rounded-xl p-6 mb-8 <?php echo $current_lang == 'ar' ? 'text-right' : 'text-left'; ?> shadow-sm">
                <div class="flex justify-between mb-2">
                    <span class="text-muted-foreground"><?php echo __('order_number'); ?></span>
                    <span class="font-bold">#<?php echo $order['id']; ?></span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-muted-foreground"><?php echo __('order_date'); ?></span>
                    <span><?php echo date('Y/m/d h:i A', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="flex justify-between border-t pt-2 mt-2">
                    <span class="text-muted-foreground"><?php echo __('total'); ?></span>
                    <span class="font-bold text-primary"><?php echo formatPrice($order['total_amount']); ?></span>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <a href="profile.php" class="btn btn-primary w-full py-3 rounded-lg"><?php echo __('track_order_btn'); ?></a>
                <a href="index.php" class="btn btn-outline w-full py-3 rounded-lg"><?php echo __('back_to_home'); ?></a>
            </div>
        </div>

    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
