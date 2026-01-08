<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// Handling Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_role') {
        $u_id = intval($_POST['user_id']);
        $new_role = $_POST['role'];
        if (in_array($new_role, ['admin', 'customer'])) {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$new_role, $u_id]);
            setFlashMessage('success', __('user_permissions_updated'));
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_user') {
        $u_id = intval($_POST['user_id']);
        // Prevent deleting self
        if ($u_id != $_SESSION['user_id']) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$u_id]);
            setFlashMessage('success', __('user_deleted_msg'));
        } else {
            setFlashMessage('error', __('cannot_delete_self'));
        }
    }
    
    redirect('users.php');
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
$total_count = count($users);
$customer_count = count(array_filter($users, function($u){ return $u['role'] === 'customer'; }));
$admin_count = count(array_filter($users, function($u){ return $u['role'] === 'admin'; }));
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_users'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content { display: none; position: absolute; left: 0; background-color: hsl(var(--card)); min-width: 180px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); z-index: 100; border-radius: 12px; overflow: hidden; border: 1px solid hsl(var(--border)); padding: 0.5rem; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-item { padding: 0.75rem 1rem; text-decoration: none; display: flex; align-items: center; gap: 0.75rem; color: hsl(var(--foreground)); cursor: pointer; transition: 0.2s; font-size: 0.875rem; border-radius: 8px; border: none; background: none; width: 100%; text-align: <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'right' : 'left'; ?>; }
        .dropdown-item:hover { background-color: hsla(var(--primary), 0.05); color: hsl(var(--primary)); }
        .dropdown-item.text-danger:hover { background-color: hsla(var(--destructive), 0.1); color: hsl(var(--destructive)); }
        
        .badge-vip { background: linear-gradient(135deg, #FFD700, #FFA500); color: white; border: none; box-shadow: 0 2px 4px rgba(255, 165, 0, 0.3); }
        .avatar-circle { width: 40px; height: 40px; border-radius: 50%; background: hsl(var(--primary)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; border: 2px solid hsl(var(--card)); box-shadow: 0 0 0 1px hsl(var(--border)); }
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
                        <h1 style="font-size: 1.75rem; font-weight: 800;"><?php echo __('manage_users'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground));"><?php echo __('users_description'); ?></p>
                    </div>
                    <button class="btn btn-glow"><i data-lucide="user-plus"></i> <?php echo __('add_user_btn'); ?></button>
                </div>

                <?php displayFlashMessages(); ?>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: hsla(220, 60%, 25%, 0.1); color: hsl(var(--primary));">
                            <i data-lucide="users"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-label"><?php echo __('total_users'); ?></div>
                            <div class="stat-value"><?php echo $total_count; ?></div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: hsla(142, 70%, 45%, 0.1); color: hsl(var(--success));">
                            <i data-lucide="user-check"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-label"><?php echo __('customers'); ?></div>
                            <div class="stat-value"><?php echo $customer_count; ?></div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: hsla(45, 85%, 55%, 0.1); color: hsl(var(--secondary));">
                            <i data-lucide="shield"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-label"><?php echo __('admins'); ?></div>
                            <div class="stat-value"><?php echo $admin_count; ?></div>
                        </div>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-header">
                        <h3 style="font-weight: 700;"><?php echo __('users_list'); ?></h3>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" placeholder="<?php echo __('search_customer_placeholder'); ?>" class="btn btn-outline" style="text-align: <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'right' : 'left'; ?>; width: 250px;">
                            <button class="btn btn-outline"><i data-lucide="filter" size="18"></i></button>
                        </div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th><?php echo __('client'); ?></th>
                                <th><?php echo __('email'); ?></th>
                                <th><?php echo __('role_status'); ?></th>
                                <th><?php echo __('registration_date'); ?></th>
                                <th><?php echo __('actions_label'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            <div class="avatar-circle">
                                                <?php if(!empty($u['image']) && $u['image'] != 'default_user.png'): ?>
                                                    <img src="../assets/images/users/<?php echo htmlspecialchars($u['image']); ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                                <?php else: ?>
                                                    <?php echo strtoupper(substr($u['full_name'], 0, 1)); ?>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div style="font-weight: 700;"><?php echo htmlspecialchars($u['full_name']); ?></div>
                                                <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground));">ID: #<?php echo $u['id']; ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.9rem;"><?php echo htmlspecialchars($u['email']); ?></div>
                                    </td>
                                    <td>
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="badge" style="background: hsla(var(--primary), 0.1); color: hsl(var(--primary));"><i data-lucide="shield" size="12"></i> <?php echo __('system_admin'); ?></span>
                                        <?php elseif($u['id'] == 1): // Placeholder for VIP logic ?>
                                            <span class="badge badge-vip">💎 <?php echo __('vip_customer'); ?></span>
                                        <?php else: ?>
                                            <span class="badge status-delivered"><?php echo __('active_customer'); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;"><?php echo date('Y/m/d', strtotime($u['created_at'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-ghost btn-icon">
                                                <i data-lucide="more-horizontal"></i>
                                            </button>
                                            <div class="dropdown-content">
                                                <form method="POST" style="margin:0;">
                                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                                    <input type="hidden" name="action" value="update_role">
                                                    <?php if($u['role'] == 'customer'): ?>
                                                        <button type="submit" name="role" value="admin" class="dropdown-item">
                                                            <i data-lucide="shield-check" size="16"></i> <?php echo __('promote_to_admin'); ?>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="submit" name="role" value="customer" class="dropdown-item">
                                                            <i data-lucide="user" size="16"></i> <?php echo __('demote_to_customer'); ?>
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                                
                                                <a href="#" class="dropdown-item">
                                                    <i data-lucide="eye" size="16"></i> <?php echo __('view_profile'); ?>
                                                </a>

                                                <form method="POST" style="margin:0;" onsubmit="return confirm('<?php echo __('confirm_delete_user'); ?>')">
                                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i data-lucide="trash-2" size="16"></i> <?php echo __('delete_account'); ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
