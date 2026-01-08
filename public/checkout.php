<?php
file_put_contents('debug_checkout.txt', "Page Accessed at " . date('H:i:s') . " - Method: " . $_SERVER['REQUEST_METHOD'] . "\n", FILE_APPEND);

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    file_put_contents('debug_checkout.txt', "Redirecting: Cart Empty\n", FILE_APPEND);
    redirect('products.php');
}

$cart_items = $_SESSION['cart'];
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Coupon Logic
$discount_amount = 0;
if (isset($_SESSION['coupon']) && $subtotal > 0) {
    $discount_amount = $subtotal * $_SESSION['coupon']['discount_percent'];
}

$shipping = $subtotal > 200 ? 0 : 25;
$total = ($subtotal - $discount_amount) + $shipping;

// Debug Logging Setup
$logFile = 'debug_checkout.txt';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $debugMsg = "-----------------\n";
    $debugMsg .= "POST Request Received at " . date('Y-m-d H:i:s') . "\n";
    $debugMsg .= "POST Data: " . print_r($_POST, true) . "\n";
    
    if (isset($_POST['place_order'])) {
        $debugMsg .= "Action: Place Order Detected\n";
        file_put_contents($logFile, $debugMsg, FILE_APPEND);

        $name = sanitizeInput($_POST['name']);
        $address = sanitizeInput($_POST['address']);
        $city = sanitizeInput($_POST['city']);
        $phone = sanitizeInput($_POST['phone']);
        $payment_method = sanitizeInput($_POST['payment_method']);
        
        $full_address = "$city, $address, $phone";

        try {
            $pdo->beginTransaction();
            file_put_contents($logFile, "Transaction Started\n", FILE_APPEND);

            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $total, $full_address, $payment_method]);
            $order_id = $pdo->lastInsertId();
            
            file_put_contents($logFile, "Order Inserted ID: $order_id\n", FILE_APPEND);

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_time) VALUES (?, ?, ?, ?)");
            $stockStmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");

            foreach ($cart_items as $item) {
                $itemStmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
                $stockStmt->execute([$item['quantity'], $item['id']]);
            }

            $pdo->commit();
            file_put_contents($logFile, "Transaction Committed\n", FILE_APPEND);
            
            unset($_SESSION['cart']);
            unset($_SESSION['coupon']); 
            redirect('order_success.php?id=' . $order_id);

        } catch (PDOException $e) {
            $pdo->rollBack();
            $errorMsg = "DB Error: " . $e->getMessage() . "\n";
            file_put_contents($logFile, $errorMsg, FILE_APPEND);
            setFlashMessage('error', __('order_processed_error') . ': ' . $e->getMessage());
        }
    } else {
        $debugMsg .= "Warning: place_order button not detected in POST\n";
        file_put_contents($logFile, $debugMsg, FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('checkout_title'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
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
        
        .radio-option { display: block; position: relative; cursor: pointer; }
        .radio-option input { position: absolute; opacity: 0; }
        .radio-box { border: 2px solid hsl(var(--border)); border-radius: var(--radius); padding: 1rem; transition: all 0.2s; display: flex; items-center; gap: 1rem; }
        .radio-option input:checked + .radio-box { border-color: hsl(var(--primary)); background: hsla(var(--primary), 0.05); }
        .radio-circle { width: 20px; height: 20px; border: 2px solid hsl(var(--border)); border-radius: 50%; position: relative; }
        .radio-option input:checked + .radio-box .radio-circle { border-color: hsl(var(--primary)); }
        .radio-option input:checked + .radio-box .radio-circle::after { content: ''; position: absolute; inset: 4px; background: hsl(var(--primary)); border-radius: 50%; }

        [dir="ltr"] .mr-2 { margin-left: 0.5rem; margin-right: 0; }
        [dir="ltr"] .ml-2 { margin-right: 0.5rem; margin-left: 0; }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem;">
        
        <?php displayFlashMessages(); ?>

        <h1 class="text-3xl font-extrabold text-center mb-8"><?php echo __('checkout_title'); ?></h1>

        <!-- Steps -->
        <div class="max-w-2xl mx-auto step-indicator">
            <div class="step completed">
                <div class="step-circle"><i data-lucide="check" size="16"></i></div>
                <div class="step-title"><?php echo __('step_cart'); ?></div>
            </div>
            <div class="step active">
                <div class="step-circle">2</div>
                <div class="step-title"><?php echo __('step_shipping'); ?></div>
            </div>
             <div class="step">
                <div class="step-circle">3</div>
                <div class="step-title"><?php echo __('step_confirm'); ?></div>
            </div>
        </div>

        <form method="POST" class="grid gap-8" id="checkout-grid">
            
            <!-- Main Content -->
            <div class="space-y-6">
                <!-- Shipping Info -->
                <div class="card p-6 rounded-xl border">
                    <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-sm">1</span>
                        <?php echo __('shipping_info'); ?>
                    </h3>
                    
                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1"><?php echo __('full_name'); ?></label>
                            <input type="text" name="name" class="form-input w-full p-2 border rounded-lg" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1"><?php echo __('phone_number'); ?></label>
                            <input type="text" name="phone" class="form-input w-full p-2 border rounded-lg" placeholder="05XXXXXXXX" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1"><?php echo __('city'); ?></label>
                        <select name="city" class="form-select w-full p-2 border rounded-lg">
                            <option value="<?php echo __('riyadh'); ?>"><?php echo __('riyadh'); ?></option>
                            <option value="<?php echo __('jeddah'); ?>"><?php echo __('jeddah'); ?></option>
                            <option value="<?php echo __('dammam'); ?>"><?php echo __('dammam'); ?></option>
                            <option value="<?php echo __('makkah'); ?>"><?php echo __('makkah'); ?></option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1"><?php echo __('shipping_address'); ?></label>
                        <textarea name="address" class="form-input w-full p-2 border rounded-lg" rows="2" placeholder="<?php echo __('address_placeholder'); ?>" required></textarea>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card p-6 rounded-xl border">
                    <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-sm">2</span>
                        <?php echo __('payment_method'); ?>
                    </h3>

                    <div class="space-y-3">
                        <label class="radio-option">
                            <input type="radio" name="payment_method" value="credit_card" checked>
                            <div class="radio-box">
                                <div class="radio-circle"></div>
                                <div class="flex-1">
                                    <div class="font-bold"><?php echo __('credit_card'); ?></div>
                                    <div class="text-xs text-muted-foreground"><?php echo __('credit_card_desc'); ?></div>
                                </div>
                                <div class="flex gap-2">
                                     <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" class="h-6">
                                     <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6">
                                </div>
                            </div>
                        </label>
                        
                        <label class="radio-option">
                            <input type="radio" name="payment_method" value="cod">
                            <div class="radio-box">
                                <div class="radio-circle"></div>
                                <div class="flex-1">
                                    <div class="font-bold"><?php echo __('cod'); ?></div>
                                    <div class="text-xs text-muted-foreground"><?php echo __('cod_desc'); ?></div>
                                </div>
                                <i data-lucide="banknote" class="text-muted-foreground"></i>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="h-fit">
                <div class="card border rounded-xl p-6 sticky top-24">
                    <h3 class="font-bold text-lg mb-4"><?php echo __('order_summary'); ?></h3>
                    
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto custom-scrollbar">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="flex gap-3 text-sm">
                            <div class="w-12 h-12 bg-muted rounded border overflow-hidden flex-shrink-0">
                                <img src="../assets/images/<?php echo htmlspecialchars($item['image']); ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <div class="font-medium line-clamp-1"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="text-muted-foreground">x<?php echo $item['quantity']; ?></div>
                            </div>
                            <div class="font-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-t pt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground"><?php echo __('subtotal'); ?></span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>

                        <?php if ($discount_amount > 0): ?>
                        <div class="flex justify-between text-success text-sm mb-2">
                            <span><?php echo __('discount'); ?> (<?php echo $_SESSION['coupon']['code']; ?>)</span>
                            <span>-<?php echo formatPrice($discount_amount); ?></span>
                        </div>
                        <?php endif; ?>

                        <div class="flex justify-between">
                            <span class="text-muted-foreground"><?php echo __('shipping'); ?></span>
                            <?php if($shipping == 0): ?>
                                <span class="text-green-600 font-bold"><?php echo __('free'); ?></span>
                            <?php else: ?>
                                <span><?php echo formatPrice($shipping); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t pt-2 mt-2">
                            <span><?php echo __('total'); ?></span>
                            <span class="text-primary"><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="btn btn-primary w-full mt-6 py-3 rounded-xl font-bold">
                        <?php echo __('confirm_order'); ?> <i data-lucide="check-circle" class="<?php echo $current_lang == 'ar' ? 'mr-2' : 'ml-2'; ?> w-5"></i>
                    </button>
                    
                    <p class="text-xs text-center text-muted-foreground mt-4">
                        <?php echo __('terms_agree'); ?> <a href="#" class="underline"><?php echo __('terms_link'); ?></a>
                    </p>
                </div>
            </div>

        </form>

    </div>

    <?php include '../includes/footer.php'; ?>
    <style>
        #checkout-grid { grid-template-columns: 1fr; }
        @media(min-width: 1024px) {
            #checkout-grid { grid-template-columns: 2fr 1fr; }
        }
    </style>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
