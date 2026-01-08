<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = sanitizeInput($_POST['name']);
    $name_en = sanitizeInput($_POST['name_en']);
    $description = sanitizeInput($_POST['description']);
    if (!empty($name)) {
        try {
            $slug = strtolower(str_replace(' ', '-', $name)) . '-' . uniqid();
            $stmt = $pdo->prepare("INSERT INTO categories (name, name_en, slug, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $name_en, $slug, $description]);
            setFlashMessage('success', __('category_added'));
        } catch (PDOException $e) {
            setFlashMessage('error', 'خطأ: ' . $e->getMessage());
        }
    }
    redirect('categories.php');
}

if (isset($_POST['delete_category'])) {
    $id = intval($_POST['cat_id']);
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('success', __('category_deleted'));
    redirect('categories.php');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_categories'); ?> - <?php echo __('admin_panel'); ?></title>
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
                        <h1 style="font-size: 1.75rem; font-weight: 800;"><?php echo __('categories'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground));"><?php echo __('categories_description'); ?></p>
                    </div>
                </div>
                
                <?php displayFlashMessages(); ?>

                <div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem; align-items: start;">
                    <!-- Add Form -->
                    <div class="table-card" style="padding: 1.5rem;">
                        <h3 style="font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i data-lucide="plus-circle" style="color: hsl(var(--primary));"></i>
                            <?php echo __('add_new_category'); ?>
                        </h3>
                        <form method="POST">
                            <div style="margin-bottom: 1.25rem;">
                                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo __('category_name_ar'); ?></label>
                                <input type="text" name="name" class="form-input" placeholder="مثال: مستلزمات القهوة" required>
                            </div>
                            <div style="margin-bottom: 1.25rem;">
                                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo __('category_name_en'); ?></label>
                                <input type="text" name="name_en" class="form-input" placeholder="Example: Coffee Supplies">
                            </div>
                            <div style="margin-bottom: 1.5rem;">
                                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo __('category_desc'); ?></label>
                                <textarea name="description" class="form-input" rows="4" placeholder="<?php echo __('category_desc'); ?>..."></textarea>
                            </div>
                            <button type="submit" name="add_category" class="btn btn-primary" style="width: 100%; border-radius: 10px; padding: 0.8rem;">
                                <i data-lucide="save"></i> <?php echo __('save_category'); ?>
                            </button>
                        </form>
                    </div>

                    <!-- List Table -->
                    <div class="table-card">
                        <div class="table-header">
                            <h3 style="font-weight: 700;"><?php echo __('current_categories'); ?></h3>
                            <button class="btn btn-ghost btn-sm"><i data-lucide="download" size="16"></i></button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th><?php echo __('category_label'); ?></th>
                                    <th><?php echo __('slug_label'); ?></th>
                                    <th><?php echo __('products'); ?></th>
                                    <th><?php echo __('actions_label'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($categories)): ?>
                                    <tr><td colspan="4" style="text-align: center; padding: 3rem; color: hsl(var(--muted-foreground));"><?php echo __('no_categories_yet'); ?></td></tr>
                                <?php else: ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <tr>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                                    <div style="width: 40px; height: 40px; background: hsl(var(--muted)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: hsl(var(--primary)); font-size: 1.2rem;">
                                                        <i data-lucide="layers"></i>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 700;"><?php echo htmlspecialchars(_d($cat, 'name')); ?></div>
                                                        <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground)); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                            <?php echo htmlspecialchars($cat['description']); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><code style="background: hsl(var(--muted)); padding: 0.2rem 0.4rem; border-radius: 4px; font-size: 0.8rem;"><?php echo htmlspecialchars($cat['slug']); ?></code></td>
                                            <td>
                                                <span class="badge" style="background: hsla(var(--primary), 0.1); color: hsl(var(--primary)); font-weight: 700;">
                                                    0 <?php echo __('products'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 0.5rem;">
                                                    <button class="btn btn-ghost btn-icon" style="width: 32px; height: 32px;"><i data-lucide="edit-2" size="14"></i></button>
                                                    <form method="POST" onsubmit="return confirm('<?php echo __('delete_category_confirm'); ?>');" style="margin: 0;">
                                                        <input type="hidden" name="cat_id" value="<?php echo $cat['id']; ?>">
                                                        <button type="submit" name="delete_category" class="btn btn-ghost btn-icon text-danger" style="width: 32px; height: 32px; color: hsl(var(--destructive));"><i data-lucide="trash-2" size="14"></i></button>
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
            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
