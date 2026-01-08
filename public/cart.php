<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Initialize Cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        setFlashMessage('error', __('login_required_cart'));
        // Redirect back to the previous page if possible, or products page
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'products.php';
        header("Location: $referer");
        exit;
    }

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    if ($_POST['action'] == 'add') {
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
            setFlashMessage('success', __('item_added'));
        }
    } elseif ($_POST['action'] == 'update') {
        $quantity = intval($_POST['quantity']);
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    } elseif ($_POST['action'] == 'remove') {
        unset($_SESSION['cart'][$product_id]);
        setFlashMessage('success', __('item_removed'));
        // If cart is empty, also clear coupon
        if (empty($_SESSION['cart'])) {
            unset($_SESSION['coupon']);
        }
    } elseif ($_POST['action'] == 'clear') {
        $_SESSION['cart'] = [];
        unset($_SESSION['coupon']);
        setFlashMessage('success', __('cart_cleared'));
    } elseif ($_POST['action'] == 'apply_coupon') {
        $code = strtoupper(trim($_POST['coupon_code']));
        if ($code === 'TECH25') {
            $_SESSION['coupon'] = ['code' => 'TECH25', 'discount_percent' => 0.25];
            setFlashMessage('success', __('coupon_applied') . ' 25%');
        } elseif ($code === 'WELCOME10') {
            $_SESSION['coupon'] = ['code' => 'WELCOME10', 'discount_percent' => 0.10];
            setFlashMessage('success', __('coupon_applied') . ' 10%');
        } else {
            setFlashMessage('error', __('coupon_invalid'));
            unset($_SESSION['coupon']);
        }
    } elseif ($_POST['action'] == 'remove_coupon') {
        unset($_SESSION['coupon']);
        setFlashMessage('success', __('coupon_removed'));
    }
    
    redirect('cart.php');
}

$cart_items = $_SESSION['cart'];
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Calculations
$discount_amount = 0;
if (isset($_SESSION['coupon']) && $subtotal > 0) {
    $discount_amount = $subtotal * $_SESSION['coupon']['discount_percent'];
}

$shipping = $subtotal > 200 ? 0 : 25; // Logic: Free shipping over 200
$final_total = ($subtotal - $discount_amount) + $shipping;

?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('cart_title'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Specific page overrides */
        .cart-grid {
            display: grid;
            gap: 2rem;
        }
        @media (min-width: 1024px) {
            .cart-grid {
                grid-template-columns: 2fr 1fr; /* 2 cols products, 1 col summary */
            }
        }

        [dir="ltr"] .mr-2 { margin-left: 0.5rem; margin-right: 0; }
        [dir="ltr"] .ml-2 { margin-right: 0.5rem; margin-left: 0; }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem; min-height: 80vh;">
        
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-muted-foreground mb-6">
            <a href="index.php" class="hover:text-primary"><?php echo __('home'); ?></a>
            <i data-lucide="<?php echo $current_lang == 'ar' ? 'chevron-left' : 'chevron-right'; ?>" class="w-4 h-4"></i>
            <span class="text-foreground font-medium"><?php echo __('cart_title'); ?></span>
        </div>

        <?php displayFlashMessages(); ?>

        <?php if (empty($cart_items)): ?>
            <!-- Empty State -->
             <div class="text-center py-20 animate-slide-up">
                <div class="bg-muted w-32 h-32 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i data-lucide="shopping-bag" class="text-muted-foreground w-16 h-16" style="opacity: 0.5;"></i>
                </div>
                <h1 class="text-2xl font-bold mb-2"><?php echo __('empty_cart'); ?></h1>
                <p class="text-muted-foreground mb-8"><?php echo __('empty_cart_desc'); ?></p>
                <a href="products.php" class="btn btn-primary btn-lg rounded-xl px-8 py-3">
                    <?php echo __('browse_products'); ?> <i data-lucide="<?php echo $current_lang == 'ar' ? 'arrow-left' : 'arrow-right'; ?>" class="<?php echo $current_lang == 'ar' ? 'mr-2' : 'ml-2'; ?> w-5 h-5"></i>
                </a>
            </div>
        <?php else: ?>
            
            <div class="cart-grid">
                
                <!-- Products Column -->
                <div class="space-y-4">
                    <h1 class="text-2xl font-bold mb-6"><?php echo __('cart_items_count'); ?> (<?php echo count($cart_items); ?>)</h1>

                    <?php $index = 0; foreach ($cart_items as $id => $item): $index++; ?>
                        <!-- Product Card -->
                        <div class="bg-card border rounded-2xl shadow-md p-4 flex gap-4 items-center animate-slide-up" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                            <!-- Image -->
                            <div class="w-24 h-24 bg-muted rounded-xl overflow-hidden flex-shrink-0 border">
                                <img src="../assets/images/<?php echo htmlspecialchars($item['image']); ?>" class="w-full h-full object-cover">
                            </div>
                            
                            <!-- Info -->
                            <div class="flex-1">
                                <h3 class="font-semibold text-lg hover:text-primary transition-colors">
                                    <a href="product-details.php?id=<?php echo $id; ?>"><?php echo htmlspecialchars($item['name']); ?></a>
                                </h3>
                                <div class="text-muted-foreground text-sm mb-3"><?php echo __('shop'); ?></div>
                                
                                <div class="flex items-center justify-between">
                                    <!-- Quantity Control -->
                                    <form method="POST" class="flex items-center border rounded-lg overflow-hidden h-9 w-fit bg-muted/20">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                        
                                        <button type="button" class="px-3 hover:bg-muted h-full flex items-center justify-center" onclick="this.nextElementSibling.stepDown(); this.form.submit()">-</button>
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" class="w-10 text-center border-none bg-transparent focus:ring-0 h-full text-sm font-medium" min="1" onchange="this.form.submit()">
                                        <button type="button" class="px-3 hover:bg-muted h-full flex items-center justify-center" onclick="this.previousElementSibling.stepUp(); this.form.submit()">+</button>
                                    </form>

                                    <div class="flex items-center gap-4">
                                        <div class="text-lg font-bold text-primary"><?php echo formatPrice($item['price'] * $item['quantity']); ?></div>
                                        
                                        <form method="POST">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                            <button type="submit" class="text-destructive hover:bg-red-50 p-2 rounded-full transition-colors" title="<?php echo __('remove'); ?>">
                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <form method="POST" class="mt-4">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-ghost text-destructive flex gap-2 items-center hover:bg-red-50 px-4 py-2 rounded-lg">
                            <i data-lucide="trash" class="w-4 h-4"></i> <?php echo __('clear_cart'); ?>
                        </button>
                    </form>
                </div>

                <!-- Summary Column -->
                <div class="h-fit">
                    <div class="bg-card border rounded-2xl shadow-md p-6 sticky top-24">
                        <h3 class="font-bold text-xl mb-6 border-b pb-4"><?php echo __('order_summary'); ?></h3>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-muted-foreground">
                                <span><?php echo __('subtotal'); ?></span>
                                <span class="font-medium text-foreground"><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            
                            <?php if ($discount_amount > 0): ?>
                            <div class="flex justify-between text-success">
                                <span><?php echo __('discount'); ?> (<?php echo $_SESSION['coupon']['code']; ?>)</span>
                                <div class="flex items-center gap-2">
                                    <span>-<?php echo formatPrice($discount_amount); ?></span>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="remove_coupon">
                                        <button type="submit" class="text-xs text-destructive hover:underline p-0 border-0 bg-transparent cursor-pointer">(<?php echo __('remove'); ?>)</button>
                                    </form>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="flex justify-between text-muted-foreground">
                                <span><?php echo __('shipping'); ?></span>
                                <?php if($shipping == 0): ?>
                                    <span class="text-success font-bold"><?php echo __('free'); ?></span>
                                <?php else: ?>
                                    <span class="font-medium text-foreground"><?php echo formatPrice($shipping); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="border-t pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-lg"><?php echo __('total'); ?></span>
                                <span class="text-2xl font-bold text-primary"><?php echo formatPrice($final_total); ?></span>
                            </div>
                        </div>

                        <!-- Apply Coupon -->
                        <?php if(!isset($_SESSION['coupon'])): ?>
                            <form method="POST" class="flex gap-2 mb-6">
                                <input type="hidden" name="action" value="apply_coupon">
                                <input type="text" name="coupon_code" class="form-input flex-1 rounded-lg text-sm" placeholder="<?php echo __('coupon_placeholder'); ?>" required>
                                <button type="submit" class="btn btn-outline whitespace-nowrap"><?php echo __('apply_coupon'); ?></button>
                            </form>
                            <div class="flex gap-2 mb-6 flex-wrap">
                                <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded cursor-pointer border border-primary/20 hover:bg-primary/20" onclick="document.querySelector('[name=coupon_code]').value='TECH25'">TECH25</span>
                                <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded cursor-pointer border border-primary/20 hover:bg-primary/20" onclick="document.querySelector('[name=coupon_code]').value='WELCOME10'">WELCOME10</span>
                            </div>
                        <?php endif; ?>

                        <a href="checkout.php" class="btn btn-primary w-full py-3 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all">
                            <?php echo __('checkout_btn'); ?> <i data-lucide="<?php echo $current_lang == 'ar' ? 'arrow-left' : 'arrow-right'; ?>" class="<?php echo $current_lang == 'ar' ? 'mr-2' : 'ml-2'; ?> w-5 h-5"></i>
                        </a>

                        <div class="mt-4 flex justify-center gap-2 grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all">
                             <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" class="h-6">
                             <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6">
                        </div>
                    </div>
                </div>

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
