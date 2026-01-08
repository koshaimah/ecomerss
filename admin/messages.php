<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    setFlashMessage('success', __('message_deleted_msg'));
    redirect('messages.php');
}

$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_messages'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    
    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="admin-main">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content">
                <?php displayFlashMessages(); ?>

                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold"><?php echo __('visitor_messages'); ?></h1>
                    <div class="badge badge-primary"><?php echo count($messages); ?> <?php echo __('messages_count_label'); ?></div>
                </div>

                <div class="card overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b bg-muted/50 text-<?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'right' : 'left'; ?>">
                                <th class="p-4 font-medium"><?php echo __('sender'); ?></th>
                                <th class="p-4 font-medium"><?php echo __('subject'); ?></th>
                                <th class="p-4 font-medium"><?php echo __('message'); ?></th>
                                <th class="p-4 font-medium"><?php echo __('order_date'); ?></th>
                                <th class="p-4 font-medium text-<?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'left' : 'right'; ?>"><?php echo __('actions_label'); ?></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($messages as $msg): ?>
                            <tr class="hover:bg-muted/20 transition">
                                <td class="p-4">
                                    <div class="font-bold"><?php echo htmlspecialchars($msg['name']); ?></div>
                                    <div class="text-sm text-muted-foreground"><?php echo htmlspecialchars($msg['email']); ?></div>
                                </td>
                                <td class="p-4 font-medium"><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <td class="p-4 text-sm text-muted-foreground max-w-md truncate">
                                    <?php echo htmlspecialchars($msg['message']); ?>
                                </td>
                                <td class="p-4 text-sm"><?php echo date('Y/m/d h:i A', strtotime($msg['created_at'])); ?></td>
                                <td class="p-4 text-<?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'left' : 'right'; ?>">
                                    <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="btn btn-sm btn-outline btn-icon" title="<?php echo __('reply'); ?>">
                                        <i data-lucide="reply"></i>
                                    </a>
                                    <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline btn-icon text-red-500 hover:text-red-700 hover:bg-red-50" onclick="return confirm('<?php echo __('confirm_delete_user'); ?>')">
                                        <i data-lucide="trash-2"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (empty($messages)): ?>
                        <div class="p-8 text-center text-muted-foreground"><?php echo __('no_new_messages'); ?></div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
