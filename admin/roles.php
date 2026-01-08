<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$roles = [
    ['name' => __('role_admin'), 'level' => 4, 'icon' => 'shield-check', 'count' => 1, 'color' => 'hsl(var(--primary))'],
    ['name' => __('role_moderator'), 'level' => 3, 'icon' => 'user-check', 'count' => 2, 'color' => 'hsl(var(--info))'],
    ['name' => __('role_vendor'), 'level' => 2, 'icon' => 'store', 'count' => 15, 'color' => 'hsl(var(--warning))'],
    ['name' => __('role_user'), 'level' => 1, 'icon' => 'user', 'count' => 1250, 'color' => 'hsl(var(--muted-foreground))'],
];
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_roles'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content-wrapper animate-fade-in">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <div>
                        <h1 style="font-size: 1.75rem; font-weight: 800;"><?php echo __('manage_roles'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground));"><?php echo __('roles_desc'); ?></p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
                    <?php foreach ($roles as $role): ?>
                    <div class="stat-card" style="flex-direction: column; align-items: flex-start; text-align: <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'right' : 'left'; ?>;">
                        <div class="flex justify-between" style="width: 100%; margin-bottom: 1rem;">
                            <div class="stat-icon" style="background: hsla(220, 60%, 25%, 0.1); color: <?php echo $role['color']; ?>;">
                                <i data-lucide="<?php echo $role['icon']; ?>"></i>
                            </div>
                            <span class="badge" style="background: hsl(var(--muted));"><?php echo __('level_label'); ?> <?php echo $role['level']; ?></span>
                        </div>
                        <h3 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 0.25rem;"><?php echo $role['name']; ?></h3>
                        <p style="color: hsl(var(--muted-foreground)); font-size: 0.85rem;"><?php echo $role['count']; ?> <?php echo __('associated_users_count'); ?></p>
                        <button class="btn btn-ghost btn-sm" style="margin-top: 1rem; width: 100%; border: 1px solid hsl(var(--border));"><?php echo __('edit_permissions'); ?></button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="table-card">
                    <div class="table-header">
                        <h3 style="font-weight: 700;"><?php echo __('active_admins'); ?></h3>
                    </div>
                    <table>
                        <thead>
                            <tr style="text-align: <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'right' : 'left'; ?>;">
                                <th class="p-4"><?php echo __('sender'); ?></th>
                                <th class="p-4"><?php echo __('current_role'); ?></th>
                                <th class="p-4"><?php echo __('registration_date'); ?></th>
                                <th class="p-4"><?php echo __('status'); ?></th>
                                <th class="p-4"><?php echo __('actions_label'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="p-4">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: hsl(var(--primary)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700;">A</div>
                                        <div>
                                            <div style="font-weight: 600;">أحمد محمد</div>
                                            <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground));">ahmed@example.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4"><span class="badge status-delivered"><?php echo __('role_admin'); ?></span></td>
                                <td class="p-4">2024/01/15</td>
                                <td class="p-4"><span class="badge status-delivered"><?php echo __('active_customer'); ?></span></td>
                                <td class="p-4"><button class="btn btn-outline btn-sm"><?php echo __('change_role'); ?></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
