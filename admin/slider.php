<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// Placeholder for slider data (In a real app, this would come from a `sliders` table)
// For now, let's assume a simple structure
$slides = [
    ['id' => 1, 'image' => 'banner1.jpg', 'title' => 'عرض الشتاء', 'link' => '/products', 'status' => 'active'],
    ['id' => 2, 'image' => 'banner2.jpg', 'title' => 'خصم 50% على الإلكترونيات', 'link' => '/category/electronics', 'status' => 'active'],
];
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_slider'); ?> - <?php echo __('admin_panel'); ?></title>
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
                        <h1 style="font-size: 1.75rem; font-weight: 800;"><?php echo __('manage_slider'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground));"><?php echo __('slider_desc'); ?></p>
                    </div>
                    <button class="btn btn-glow"><i data-lucide="plus"></i> <?php echo __('add_slide_btn'); ?></button>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($slides as $slide): ?>
                    <div class="table-card" style="padding: 1rem; text-align: <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'right' : 'left'; ?>;">
                        <img src="../assets/images/<?php echo $slide['image']; ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem;" onerror="this.src='https://placehold.co/800x400/1a2e4c/ffffff?text=Slide+Preview'">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <div>
                                <h3 style="font-weight: 700;"><?php echo htmlspecialchars($slide['title']); ?></h3>
                                <p style="font-size: 0.8rem; color: hsl(var(--muted-foreground));"><?php echo htmlspecialchars($slide['link']); ?></p>
                            </div>
                            <span class="badge status-delivered"><?php echo __('slide_active'); ?></span>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button class="btn btn-outline" style="flex: 1;"><i data-lucide="edit-2" size="16"></i> <?php echo __('edit_label'); ?></button>
                            <button class="btn btn-outline" style="color: hsl(var(--destructive)); border-color: hsla(var(--destructive), 0.2);"><i data-lucide="trash-2" size="16"></i></button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
