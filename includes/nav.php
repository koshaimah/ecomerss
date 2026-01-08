<?php
// حساب عدد عناصر السلة
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!-- Top Bar -->
<div class="top-bar">
    <div class="container flex justify-between items-center">
        <div class="flex gap-4 items-center">
            <!-- Language Switcher -->
            <div class="flex gap-2 border-l border-white/20 pl-4 ml-4">
                <a href="?lang=ar" class="hover:text-amber-400 <?php echo $current_lang == 'ar' ? 'font-black underline' : ''; ?>">عربي</a>
                <span class="opacity-50">|</span>
                <a href="?lang=en" class="hover:text-amber-400 <?php echo $current_lang == 'en' ? 'font-black underline' : ''; ?>">EN</a>
            </div>
            <!-- Currency Switcher -->
            <div class="flex gap-2">
                <a href="?currency=sar" class="hover:text-amber-400 <?php echo ($_SESSION['currency'] ?? 'SAR') == 'SAR' ? 'font-black underline' : ''; ?>">SAR</a>
                <span class="opacity-50">|</span>
                <a href="?currency=usd" class="hover:text-amber-400 <?php echo ($_SESSION['currency'] ?? 'USD') == 'USD' ? 'font-black underline' : ''; ?>">USD</a>
            </div>
        </div>
        <div class="flex gap-4 text-xs opacity-90">
            <a href="#"><?php echo __('help'); ?></a>
            <a href="#"><?php echo __('returns'); ?></a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar">
    <div class="container flex justify-between items-center">
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-2">
            <div style="background: linear-gradient(135deg, hsl(var(--secondary)), hsl(45, 93%, 40%)); color: white; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.5rem;">
                <?php echo strtoupper(substr(__('mystore'), 0, 1)); ?>
            </div>
            <span class="font-bold text-xl" style="background: linear-gradient(to right, hsl(var(--primary)), hsl(260, 90%, 50%)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <?php echo __('mystore'); ?>
            </span>
        </a>

        <!-- Search -->
        <div class="search-box hidden-mobile">
            <input type="text" class="search-input" placeholder="<?php echo __('search_placeholder'); ?>">
            <i data-lucide="search" class="search-icon"></i>
        </div>

        <!-- Links -->
        <ul class="flex gap-6 items-center hidden-mobile" style="margin: 0 2rem;">
            <li><a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><?php echo __('home'); ?></a></li>
            <li><a href="products.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>"><?php echo __('shop'); ?></a></li>
            <li><a href="offers.php" class="nav-link"><?php echo __('offers'); ?></a></li>
            <li><a href="contact.php" class="nav-link"><?php echo __('contact'); ?></a></li>
        </ul>

        <!-- Actions -->
        <div class="flex items-center gap-2">
            
            <button class="btn btn-ghost btn-icon">
                <i data-lucide="moon"></i>
            </button>

            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <a href="../admin/dashboard.php"
                        class="btn btn-outline dashboard-btn"
                        title="<?php echo __('dashboard'); ?>">
                        <?php echo __('dashboard'); ?>
                    </a>
                <?php endif; ?>

                <a href="wishlist.php" class="btn btn-ghost btn-icon relative" title="<?php echo __('wishlist'); ?>">
                    <i data-lucide="heart"></i>
                </a>
                
                <a href="cart.php" class="btn btn-ghost btn-icon" style="position: relative;">
                    <i data-lucide="shopping-cart"></i>
                    <?php if($cart_count > 0): ?>
                        <span class="badge-count"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>

                <div style="position: relative; margin-right: 0.5rem;">
                    <a href="profile.php" class="btn btn-ghost" style="border: 1px solid hsl(var(--border)); border-radius: 20px; padding: 0.25rem 0.5rem 0.25rem 0.25rem; display: flex; align-items: center; gap: 0.5rem;">
                        <div style="width: 28px; height: 28px; background: hsl(var(--primary)); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">
                            <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?>
                        </div>
                        <span class="text-sm font-bold" style="padding-left: 0.5rem;"><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                    </a>
                </div>
            <?php else: ?>
                 <a href="login.php" class="btn btn-primary" style="padding: 0.5rem 1.25rem;">
                    <?php echo __('login'); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<style>
    @media (max-width: 768px) {
        .hidden-mobile { display: none !important; }
    }
</style>
