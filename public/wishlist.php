<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Wishlist Logic (Mocked using Session for MVP as per plan)
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    if (!in_array($id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $id;
        setFlashMessage('success', __('wishlist_item_added'));
    }
    redirect('wishlist.php');
}

if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    if (($key = array_search($id, $_SESSION['wishlist'])) !== false) {
        unset($_SESSION['wishlist'][$key]);
        setFlashMessage('success', __('wishlist_item_removed'));
    }
    redirect('wishlist.php');
}

$wishlist_ids = $_SESSION['wishlist'];
$products = [];
if (!empty($wishlist_ids)) {
    $placeholders = str_repeat('?,', count($wishlist_ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($wishlist_ids);
    $products = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('wishlist_title'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        [dir="ltr"] .ml-2 { margin-right: 0.5rem; margin-left: 0; }
        [dir="ltr"] .mr-2 { margin-left: 0.5rem; margin-right: 0; }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem; min-height: 60vh;">
        
        <?php displayFlashMessages(); ?>

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <i data-lucide="heart" class="text-red-500"></i> 
                <?php echo __('wishlist_title'); ?>
            </h1>
            <?php if(!empty($products)): ?>
                <button class="btn btn-outline text-red-500 hover:bg-red-50"><?php echo __('clear_wishlist'); ?></button>
            <?php endif; ?>
        </div>

        <?php if (empty($products)): ?>
            <div class="text-center py-20">
                <div class="bg-muted w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="heart-off" class="text-muted-foreground w-10 h-10"></i>
                </div>
                <h3 class="text-xl font-bold mb-2"><?php echo __('empty_wishlist'); ?></h3>
                <p class="text-muted-foreground mb-8"><?php echo __('empty_wishlist_desc'); ?></p>
                <a href="products.php" class="btn btn-primary"><?php echo __('browse_products'); ?></a>
            </div>
        <?php else: ?>
            <div class="grid gap-6 mb-12" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                <?php foreach ($products as $product): ?>
                    <div class="product-card group relative">
                        <!-- Remove Implementation -->
                         <a href="wishlist.php?remove=<?php echo $product['id']; ?>" class="absolute top-2 <?php echo $current_lang == 'ar' ? 'left-2' : 'right-2'; ?> z-20 bg-white text-red-500 p-2 rounded-full shadow-sm hover:bg-red-50" title="<?php echo __('remove'); ?>">
                            <i data-lucide="trash-2" size="16"></i>
                         </a>

                        <!-- Reuse Product Card Partial Logic manually since partial assumes $product variable context -->
                        <div class="product-image-wrapper">
                            <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" class="product-image">
                             <form method="POST" action="cart.php" class="add-to-cart-overlay">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="btn btn-primary w-full rounded-full shadow-md">
                                    <i data-lucide="shopping-cart" class="<?php echo $current_lang == 'ar' ? 'ml-2' : 'mr-2'; ?> w-4"></i> 
                                    <?php echo __('add_to_cart'); ?>
                                </button>
                            </form>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">
                                <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                    <?php echo htmlspecialchars(_d($product, 'name')); ?>
                                </a>
                            </h3>
                            <div class="price-box">
                                <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <?php include '../includes/footer.php'; ?>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
