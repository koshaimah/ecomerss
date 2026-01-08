<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();
$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $gender = sanitizeInput($_POST['gender']);
    $dob = sanitizeInput($_POST['dob']);
    
    // Handle Image Upload
    $image = $_SESSION['user_image'] ?? 'default_user.png'; // Fallback logic needs DB fetch actually
    // Ideally we fetch current user data first to get current image
    
    try {
        $updateStmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, address = ?, gender = ?, date_of_birth = ? WHERE id = ?");
        $updateStmt->execute([$full_name, $phone, $address, $gender, $dob, $user_id]);
        
        $_SESSION['user_name'] = $full_name; // Update session
        $success_msg = __('profile_updated_success');
    } catch (PDOException $e) {
        $error_msg = $current_lang == 'ar' ? "حدث خطأ: " : "Error: " . $e->getMessage();
    }
}

// Fetch user fresh data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch orders
$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$user_id]);
$orders_list = $orders->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('profile'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .profile-layout { display: grid; grid-template-columns: 260px 1fr; gap: 2rem; align-items: start; }
        .sidebar-menu { background: hsl(var(--card)); border: 1px solid hsl(var(--border)); border-radius: var(--radius); overflow: hidden; }
        .menu-item { display: flex; items-center; gap: 0.75rem; padding: 1rem; color: hsl(var(--muted-foreground)); cursor: pointer; transition: 0.2s; border-right: 3px solid transparent; }
        <?php if($lang_data['dir'] == 'ltr'): ?>
        .menu-item { border-right: none; border-left: 3px solid transparent; }
        .menu-item:hover, .menu-item.active { border-left-color: hsl(var(--primary)); }
        <?php else: ?>
        .menu-item:hover, .menu-item.active { border-right-color: hsl(var(--primary)); }
        <?php endif; ?>
        .menu-item:hover, .menu-item.active { background: hsla(var(--primary), 0.05); color: hsl(var(--primary)); }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        @media (max-width: 768px) {
            .profile-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
        
        <?php if($success_msg): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if($error_msg): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="profile-layout">
            
            <!-- Sidebar -->
            <aside class="sidebar-menu sticky top-24">
                <div class="p-6 text-center border-b">
                     <div style="width: 80px; height: 80px; background: hsl(var(--primary)); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; margin: 0 auto 1rem; overflow: hidden;">
                        <?php if(!empty($user['image']) && $user['image'] != 'default_user.png'): ?>
                            <img src="../assets/images/users/<?php echo htmlspecialchars($user['image']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-bold text-lg"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                    <p class="text-sm text-muted-foreground"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>

                <div class="menu-item active" onclick="switchTab('orders', this)">
                    <i data-lucide="package"></i> <?php echo __('my_orders'); ?>
                </div>
                <div class="menu-item" onclick="switchTab('profile', this)">
                    <i data-lucide="user"></i> <?php echo __('edit_profile'); ?>
                </div>
                <a href="logout.php" class="menu-item text-red-500 hover:text-red-600 hover:bg-red-50">
                    <i data-lucide="log-out"></i> <?php echo __('logout'); ?>
                </a>
            </aside>

            <!-- Main Content -->
            <main>
                <!-- Orders Tab -->
                <div id="orders" class="tab-content active">
                    <h1 class="text-2xl font-bold mb-6"><?php echo __('order_history'); ?></h1>
                    <?php if (empty($orders_list)): ?>
                        <div class="card p-12 text-center border rounded-xl">
                            <i data-lucide="package-open" size="48" class="mx-auto text-muted-foreground mb-4"></i>
                            <h3 class="font-bold text-lg mb-2"><?php echo __('no_orders'); ?></h3>
                            <a href="products.php" class="btn btn-primary"><?php echo __('shop'); ?></a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($orders_list as $order): ?>
                            <div class="card border rounded-xl p-6">
                                <div class="flex justify-between mb-2">
                                    <h3 class="font-bold"><?php echo __('order'); ?> #<?php echo $order['id']; ?></h3>
                                    <span class="badge badge-secondary"><?php echo $order['status']; ?></span>
                                </div>
                                <div class="text-sm text-muted-foreground mb-2"><?php echo date('Y/m/d', strtotime($order['created_at'])); ?></div>
                                <div class="font-bold text-primary"><?php echo formatPrice($order['total_amount']); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Edit Profile Tab -->
                <div id="profile" class="tab-content">
                    <h1 class="text-2xl font-bold mb-6"><?php echo __('edit_profile'); ?></h1>
                    <div class="card border rounded-xl p-6">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1"><?php echo __('full_name'); ?></label>
                                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" class="form-input w-full p-2 border rounded" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1"><?php echo __('email'); ?></label>
                                    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-input w-full p-2 border rounded bg-muted" disabled>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1"><?php echo __('phone'); ?></label>
                                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="form-input w-full p-2 border rounded">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1"><?php echo __('dob'); ?></label>
                                    <input type="date" name="dob" value="<?php echo htmlspecialchars($user['date_of_birth'] ?? ''); ?>" class="form-input w-full p-2 border rounded">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1"><?php echo __('gender'); ?></label>
                                <select name="gender" class="form-select w-full p-2 border rounded">
                                    <option value=""><?php echo __('select_gender'); ?></option>
                                    <option value="male" <?php echo ($user['gender'] ?? '') == 'male' ? 'selected' : ''; ?>><?php echo __('male'); ?></option>
                                    <option value="female" <?php echo ($user['gender'] ?? '') == 'female' ? 'selected' : ''; ?>><?php echo __('female'); ?></option>
                                </select>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium mb-1"><?php echo __('address'); ?></label>
                                <textarea name="address" class="form-input w-full p-2 border rounded" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>

                            <button type="submit" name="update_profile" class="btn btn-primary"><?php echo __('save_changes'); ?></button>
                        </form>
                    </div>
                </div>
            </main>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script>
        function switchTab(tabId, element) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.menu-item').forEach(el => el.classList.remove('active'));
            
            // Show target
            document.getElementById(tabId).classList.add('active');
            element.classList.add('active');
        }
    </script>
</body>
</html>
