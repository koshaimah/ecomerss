<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// جلب المنتجات المميزة (Latest 4 Featured)
try {
    $featured_products = $pdo->query("
        SELECT p.*, c.name as category_name, c.name_en as category_name_en 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.is_featured = 1 
        ORDER BY p.created_at DESC LIMIT 4
    ")->fetchAll();
} catch (PDOException $e) {
    // Fallback if columns don't exist yet
    $featured_products = $pdo->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 4")->fetchAll();
}

// جلب أحدث المنتجات (Latest 4)
try {
    $recent_products = $pdo->query("
        SELECT p.*, c.name as category_name, c.name_en as category_name_en 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.created_at DESC LIMIT 4
    ")->fetchAll();
} catch (PDOException $e) {
    // Fallback
    $recent_products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4")->fetchAll();
}

// جلب الأقسام
$categories = $pdo->query("SELECT * FROM categories LIMIT 6")->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('home'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem;">
        
        <!-- Hero Section -->
        <div class="hero-section">
            <!-- Simulated Slider Content -->
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=2070&auto=format&fit=crop');">
                <div class="hero-content animate-slide-up">
                    <span class="badge" style="background: hsl(var(--secondary)); color: black; padding: 0.5rem 1rem; border-radius: 99px; font-weight: bold; margin-bottom: 1rem; display: inline-block;">✨ <?php echo __('exclusive_offers'); ?></span>
                    <h1 class="text-4xl font-extrabold mb-4" style="line-height: 1.2;">
                        <?php echo __('hero_title_1'); ?><br>
                        <span style="color: hsl(var(--secondary));"><?php echo __('hero_title_2'); ?></span>
                    </h1>
                    <p class="text-lg mb-8" style="opacity: 0.9;">
                        <?php echo __('hero_desc'); ?>
                    </p>
                    <a href="products.php" class="btn btn-primary text-lg" style="padding: 0.75rem 2rem;">
                        <?php echo __('shop'); ?> <i data-lucide="<?php echo $current_lang == 'ar' ? 'arrow-left' : 'arrow-right'; ?>" style="margin-right: 0.5rem;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold"><?php echo __('browse_categories'); ?></h2>
            <a href="categories.php" class="text-primary font-bold flex items-center gap-1">
                <?php echo __('view_all'); ?> 
                <i data-lucide="<?php echo $current_lang == 'ar' ? 'arrow-left' : 'arrow-right'; ?>" style="width: 16px;"></i>
            </a>
        </div>

        <div class="grid gap-6 mb-12" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));">
            <?php foreach($categories as $cat): ?>
            <a href="products.php?category=<?php echo $cat['slug']; ?>" class="card text-center p-4 rounded-xl shadow-sm hover:shadow-md transition card-hover" style="background: hsl(var(--card)); border: 1px solid hsl(var(--border)); padding: 1.5rem;">
                <div style="width: 60px; height: 60px; background: hsla(var(--primary), 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: hsl(var(--primary));">
                    <i data-lucide="box"></i>
                </div>
                <h3 class="font-bold"><?php echo htmlspecialchars(_d($cat, 'name')); ?></h3>
                <p class="text-xs text-muted-foreground mt-1"><?php echo __('browse_products'); ?></p>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Featured Products -->
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold flex items-center gap-2">
                <i data-lucide="trending-up" class="text-secondary"></i> <?php echo __('featured_products'); ?>
            </h2>
            <a href="products.php?filter=featured" class="text-primary font-bold"><?php echo __('view_all'); ?></a>
        </div>

        <div class="grid gap-6 mb-12" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
            <?php foreach ($featured_products as $product): ?>
                <?php include 'partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>

        <!-- Promo Banner -->
        <div class="mb-12 rounded-2xl overflow-hidden relative" style="background: linear-gradient(135deg, hsl(var(--primary)), hsl(280, 80%, 40%)); padding: 4rem 2rem; text-align: center; color: white;">
            <!-- Blur effect circle -->
            <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: hsl(var(--secondary)); opacity: 0.2; border-radius: 50%; filter: blur(50px);"></div>
            
            <div style="position: relative; z-index: 2;">
                <h2 class="text-4xl font-extrabold mb-4"><?php echo __('promo_title'); ?></h2>
                <p class="text-lg mb-8 opacity-90">
                    <?php echo __('promo_desc'); ?>
                </p>
                <a href="products.php" class="btn" style="background: white; color: hsl(var(--primary)); padding: 0.75rem 2.5rem; font-weight: bold; border-radius: 99px;"><?php echo __('shop'); ?></a>
            </div>
        </div>

        <!-- New Arrivals -->
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold flex items-center gap-2">
                <i data-lucide="star" class="text-secondary"></i> <?php echo __('new_arrivals'); ?>
            </h2>
        </div>

        <div class="grid gap-6 mb-12" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
            <?php foreach ($recent_products as $product): ?>
                <?php include 'partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
        
        <!-- Stats Section -->
        <div class="grid gap-6 mb-12" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); text-align: center;">
            <div class="p-6 rounded-2xl bg-card border shadow-sm">
                <div class="text-4xl font-extrabold text-primary mb-2">+10K</div>
                <div class="text-muted-foreground"><?php echo __('stats_products'); ?></div>
            </div>
            <div class="p-6 rounded-2xl bg-card border shadow-sm">
                <div class="text-4xl font-extrabold text-secondary mb-2">+50K</div>
                <div class="text-muted-foreground"><?php echo __('stats_customers'); ?></div>
            </div>
            <div class="p-6 rounded-2xl bg-card border shadow-sm">
                <div class="text-4xl font-extrabold text-primary mb-2">99%</div>
                <div class="text-muted-foreground"><?php echo __('stats_satisfaction'); ?></div>
            </div>
            <div class="p-6 rounded-2xl bg-card border shadow-sm">
                <div class="text-4xl font-extrabold text-secondary mb-2">24/7</div>
                <div class="text-muted-foreground"><?php echo __('stats_support'); ?></div>
            </div>
        </div>

    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
