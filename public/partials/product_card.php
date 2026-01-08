<?php
// تأكد من وجود المتغير $product
if (!isset($product)) return;
$has_discount = false; // logic later
$is_new = (strtotime($product['created_at']) > strtotime('-7 days'));
?>
<div class="product-card group">
    <div class="product-image-wrapper">
        <!-- Badges -->
        <div class="card-badges">
            <?php if($is_new): ?>
                <span class="card-badge bg-new"><?php echo $current_lang == 'ar' ? 'جديد' : 'New'; ?></span>
            <?php endif; ?>
            <?php if($has_discount): ?>
                <span class="card-badge bg-sale">-20%</span>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <?php 
                $in_wishlist = isset($_SESSION['wishlist']) && in_array($product['id'], $_SESSION['wishlist']);
            ?>
            <a href="wishlist.php?add=<?php echo $product['id']; ?>" 
               class="action-btn <?php echo $in_wishlist ? 'active' : ''; ?>" 
               title="<?php echo $in_wishlist ? __('wishlist') : __('add_to_wishlist'); ?>"
               style="<?php echo $in_wishlist ? 'background: hsl(var(--primary)); color: white;' : ''; ?>">
                <i data-lucide="heart" style="width: 16px; <?php echo $in_wishlist ? 'fill: currentColor;' : ''; ?>"></i>
            </a>
            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="action-btn" title="<?php echo $current_lang == 'ar' ? 'نظرة سريعة' : 'Quick View'; ?>"><i data-lucide="eye" style="width: 16px;"></i></a>
        </div>

        <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
        
            <form method="POST" action="cart.php" class="add-to-cart-overlay" onsubmit="if(!<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>){ alert('<?php echo $current_lang == 'ar' ? 'يرجى تسجيل الدخول أولاً لإضافة المنتجات للسلة!' : 'Please login first to add products to cart!'; ?>'); window.location.href='login.php'; return false; }">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="action" value="add">
            <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 99px; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
                <i data-lucide="shopping-cart" style="<?php echo $current_lang == 'ar' ? 'margin-left: 0.5rem;' : 'margin-right: 0.5rem;'; ?> width: 16px;"></i> <?php echo __('add_to_cart'); ?>
            </button>
        </form>
    </div>
    
    <div class="product-info">
        <div class="product-category"><?php echo htmlspecialchars(_d($product, 'category_name') ?: __('shop')); ?></div> 
        <h3 class="product-title"><a href="product-details.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars(_d($product, 'name')); ?></a></h3>
        <div class="stars">★★★★☆ <span class="text-muted-foreground text-xs">(45)</span></div>
        <div class="price-box">
            <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
            <?php if($has_discount): ?>
                <span class="old-price"><?php echo formatPrice($product['price'] * 1.2); ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
