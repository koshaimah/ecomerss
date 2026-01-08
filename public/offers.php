<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Fetch discounted products with category names
try {
    $products = $pdo->query("
        SELECT p.*, c.name as category_name, c.name_en as category_name_en 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.price DESC LIMIT 8
    ")->fetchAll();
} catch (PDOException $e) {
    $products = $pdo->query("SELECT * FROM products ORDER BY price DESC LIMIT 8")->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('offers'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem;">
        
        <!-- Hero Banner -->
        <div class="rounded-2xl overflow-hidden relative mb-12" style="background: linear-gradient(135deg, hsl(var(--primary)), hsl(280, 80%, 30%)); color: white; text-align: center; padding: 4rem 2rem;">
            <!-- Decorative circles -->
            <div style="position: absolute; top: -50%; left: -10%; width: 500px; height: 500px; background: radial-gradient(circle, hsla(var(--secondary), 0.3), transparent 70%); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -50%; right: -10%; width: 500px; height: 500px; background: radial-gradient(circle, hsla(var(--secondary), 0.3), transparent 70%); border-radius: 50%;"></div>
            
            <div class="relative z-10">
                <span class="inline-block py-1 px-3 rounded-full bg-white/20 backdrop-blur-sm text-sm font-bold mb-4">✨ <?php echo __('limited_offers'); ?></span>
                <h1 class="text-5xl font-extrabold mb-4"><?php echo __('offers_hero_title'); ?></h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto mb-8">
                    <?php echo __('offers_hero_desc'); ?>
                </p>
                <div class="flex gap-4 justify-center">
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-3 w-20">
                        <div class="text-2xl font-bold">02</div>
                        <div class="text-xs"><?php echo __('day'); ?></div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-3 w-20">
                        <div class="text-2xl font-bold">12</div>
                        <div class="text-xs"><?php echo __('hour'); ?></div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-lg p-3 w-20">
                        <div class="text-2xl font-bold">45</div>
                        <div class="text-xs"><?php echo __('minute'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coupons Section -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6 flex items-center gap-2"><i data-lucide="ticket" class="text-secondary"></i> <?php echo __('discount_coupons'); ?></h2>
            
            <div class="grid gap-6" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                <!-- Coupon 1 -->
                <div class="card p-6 border-2 border-dashed border-primary/30 rounded-xl bg-primary/5 flex justify-between items-center relative overflow-hidden">
                    <div style="position: absolute; left: -10px; top: 50%; width: 20px; height: 20px; background: hsl(var(--background)); border-radius: 50%; transform: translateY(-50%); box-shadow: inset -2px 0 2px rgba(0,0,0,0.1);"></div>
                    <div style="position: absolute; right: -10px; top: 50%; width: 20px; height: 20px; background: hsl(var(--background)); border-radius: 50%; transform: translateY(-50%); box-shadow: inset 2px 0 2px rgba(0,0,0,0.1);"></div>
                    
                    <div>
                        <div class="text-2xl font-extrabold text-primary mb-1">25% OFF</div>
                        <div class="text-sm text-muted-foreground mb-3"><?php echo __('on_all_electronics'); ?></div>
                        <div class="bg-background border rounded px-3 py-1 font-mono text-sm font-bold tracking-wider inline-flex items-center gap-2">
                            TECH25 <i data-lucide="copy" size="14" class="cursor-pointer text-muted-foreground hover:text-primary"></i>
                        </div>
                    </div>
                    <div class="text-primary opacity-20 transform rotate-12">
                        <i data-lucide="gift" size="64"></i>
                    </div>
                </div>

                <!-- Coupon 2 -->
                <div class="card p-6 border-2 border-dashed border-secondary/50 rounded-xl bg-secondary/5 flex justify-between items-center relative overflow-hidden">
                     <div style="position: absolute; left: -10px; top: 50%; width: 20px; height: 20px; background: hsl(var(--background)); border-radius: 50%; transform: translateY(-50%); box-shadow: inset -2px 0 2px rgba(0,0,0,0.1);"></div>
                    <div style="position: absolute; right: -10px; top: 50%; width: 20px; height: 20px; background: hsl(var(--background)); border-radius: 50%; transform: translateY(-50%); box-shadow: inset 2px 0 2px rgba(0,0,0,0.1);"></div>

                    <div>
                        <div class="text-2xl font-extrabold text-secondary mb-1">10% OFF</div>
                        <div class="text-sm text-muted-foreground mb-3"><?php echo __('welcome_discount_new'); ?></div>
                         <div class="bg-background border rounded px-3 py-1 font-mono text-sm font-bold tracking-wider inline-flex items-center gap-2">
                            WELCOME10 <i data-lucide="copy" size="14" class="cursor-pointer text-muted-foreground hover:text-primary"></i>
                        </div>
                    </div>
                     <div class="text-secondary opacity-20 transform rotate-12">
                        <i data-lucide="party-popper" size="64"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deals Grid -->
        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2"><i data-lucide="zap" class="text-warning"></i> <?php echo __('daily_deals'); ?></h2>
        <div class="grid gap-6 mb-12" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
            <?php foreach ($products as $product): ?>
                <?php $has_discount = true; // Force discount badge for offers page ?>
                <?php include 'partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>

    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
