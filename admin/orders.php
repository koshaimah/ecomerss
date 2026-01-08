<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// تحديث الحالة
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = sanitizeInput($_POST['status']);
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $order_id]);
    setFlashMessage('success', __('order_updated_msg'));
    redirect('orders.php');
}

// تصفية حسب الحالة (Tabs Logic)
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$sql = "SELECT o.*, u.full_name as customer_name FROM orders o JOIN users u ON o.user_id = u.id";

if ($status_filter != 'all') {
    $sql .= " WHERE o.status = " . $pdo->quote($status_filter);
}
$sql .= " ORDER BY o.created_at DESC";

$orders = $pdo->query($sql)->fetchAll();

// Counts for tabs
$counts = [];
foreach(['all', 'pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s) {
    if ($s == 'all') {
        $counts[$s] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    } else {
        $counts[$s] = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = '$s'")->fetchColumn();
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_orders'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .tabs { display: flex; gap: 0.5rem; background: hsl(var(--card)); padding: 0.5rem; border-radius: 12px; border: 1px solid hsl(var(--border)); margin-bottom: 2rem; overflow-x: auto; }
        .tab-item { padding: 0.6rem 1.2rem; min-width: max-content; color: hsl(var(--muted-foreground)); border-radius: 8px; transition: all 0.2s; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.6rem; }
        .tab-item:hover { background: hsla(var(--primary), 0.05); color: hsl(var(--primary)); }
        .tab-item.active { background: hsl(var(--primary)); color: hsl(var(--primary-foreground)); }
        .tab-count { background: hsla(0, 0%, 100%, 0.2); padding: 0.1rem 0.5rem; border-radius: 6px; font-size: 0.75rem; }
        .active .tab-count { background: hsla(0, 0%, 0%, 0.2); }
    </style>
</head>
<body>

    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content-wrapper animate-fade-in">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <div>
                        <h1 style="font-size: 1.75rem; font-weight: 800;"><?php echo __('orders'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground));"><?php echo __('orders_description'); ?></p>
                    </div>
                </div>

                <?php displayFlashMessages(); ?>

                <!-- Filter Tabs -->
                <div class="tabs">
                    <a href="?status=all" class="tab-item <?php echo $status_filter == 'all' ? 'active' : ''; ?>">
                        <?php echo __('all'); ?> <span class="tab-count"><?php echo $counts['all']; ?></span>
                    </a>
                    <a href="?status=pending" class="tab-item <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">
                        <i data-lucide="clock" size="16"></i> <?php echo __('pending'); ?> <span class="tab-count"><?php echo $counts['pending']; ?></span>
                    </a>
                    <a href="?status=processing" class="tab-item <?php echo $status_filter == 'processing' ? 'active' : ''; ?>">
                        <i data-lucide="package" size="16"></i> <?php echo __('processing'); ?> <span class="tab-count"><?php echo $counts['processing']; ?></span>
                    </a>
                    <a href="?status=shipped" class="tab-item <?php echo $status_filter == 'shipped' ? 'active' : ''; ?>">
                        <i data-lucide="truck" size="16"></i> <?php echo __('shipped'); ?> <span class="tab-count"><?php echo $counts['shipped']; ?></span>
                    </a>
                    <a href="?status=delivered" class="tab-item <?php echo $status_filter == 'delivered' ? 'active' : ''; ?>">
                        <i data-lucide="check-circle" size="16"></i> <?php echo __('delivered'); ?> <span class="tab-count"><?php echo $counts['delivered']; ?></span>
                    </a>
                    <a href="?status=cancelled" class="tab-item <?php echo $status_filter == 'cancelled' ? 'active' : ''; ?>">
                        <i data-lucide="x-circle" size="16"></i> <?php echo __('cancelled'); ?> <span class="tab-count"><?php echo $counts['cancelled']; ?></span>
                    </a>
                </div>

                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th><?php echo __('order_num'); ?></th>
                                <th><?php echo __('customer_name'); ?></th>
                                <th><?php echo __('order_date'); ?></th>
                                <th><?php echo __('final_amount'); ?></th>
                                <th><?php echo __('payment_method'); ?></th>
                                <th><?php echo __('status'); ?></th>
                                <th><?php echo __('actions_label'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="7" style="padding: 4rem; text-align: center; color: hsl(var(--muted-foreground));">
                                        <i data-lucide="inbox" size="48" style="opacity: 0.2; margin-bottom: 1rem; display: block; margin-inline: auto;"></i>
                                        <?php echo __('no_orders_to_display'); ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><span style="font-weight: 800; color: hsl(var(--primary));">#<?php echo $order['id']; ?></span></td>
                                    <td>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;"><?php echo date('Y/m/d', strtotime($order['created_at'])); ?></div>
                                        <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground));"><?php echo date('h:i A', strtotime($order['created_at'])); ?></div>
                                    </td>
                                    <td><span style="font-weight: 700;"><?php echo formatPrice($order['total_amount']); ?></span></td>
                                    <td><span class="badge" style="background: hsl(var(--muted));"><?php echo __('bank_transfer'); ?></span></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'status-pending';
                                        $statusText = __('pending');
                                        $statusIcon = 'clock';
                                        switch($order['status']) {
                                            case 'processing': $statusClass = 'status-processing'; $statusText = __('processing'); $statusIcon = 'package'; break;
                                            case 'shipped': $statusClass = 'status-shipped'; $statusText = __('shipped'); $statusIcon = 'truck'; break;
                                            case 'delivered': $statusClass = 'status-delivered'; $statusText = __('delivered'); $statusIcon = 'check-circle'; break;
                                            case 'cancelled': $statusClass = 'status-cancelled'; $statusText = __('cancelled'); $statusIcon = 'x-circle'; break;
                                        }
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>">
                                            <i data-lucide="<?php echo $statusIcon; ?>" size="12"></i>
                                            <?php echo $statusText; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                                            <a href="print_invoice.php?id=<?php echo $order['id']; ?>" target="_blank" class="btn btn-ghost" style="padding: 0.5rem;" title="<?php echo __('invoice'); ?>">
                                                <i data-lucide="file-text" size="18"></i>
                                            </a>
                                            <form method="POST" style="margin: 0;">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="status" onchange="this.form.submit()" class="btn btn-outline" style="padding: 0.4rem; font-size: 0.8rem; width: 110px;">
                                                    <option selected disabled><?php echo __('update_ellipsis'); ?></option>
                                                    <option value="pending"><?php echo __('mark_pending'); ?></option>
                                                    <option value="processing"><?php echo __('mark_processing'); ?></option>
                                                    <option value="shipped"><?php echo __('mark_shipped'); ?></option>
                                                    <option value="delivered"><?php echo __('mark_delivered'); ?></option>
                                                    <option value="cancelled"><?php echo __('mark_cancelled'); ?></option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
