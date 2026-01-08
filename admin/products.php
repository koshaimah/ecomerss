<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// حذف المنتج
if (isset($_POST['delete_product'])) {
    $id = intval($_POST['product_id']);
    
    try {
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            if ($img && $img != 'default.jpg' && file_exists("../assets/images/$img")) unlink("../assets/images/$img");
            setFlashMessage('success', __('product_deleted_success'));
        } else {
            setFlashMessage('error', __('delete_error'));
        }
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            setFlashMessage('error', __('delete_product_error_fk'));
        } else {
            setFlashMessage('error', __('delete_error') . ': ' . $e->getMessage());
        }
    }
    redirect('products.php');
}

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_products'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .view-toggle { 

         display: flex;
         gap: 0.25rem;
         background:
         hsl(var(--muted));
         padding: 0.35rem; 
         border-radius: 10px; 
         border: 1px solid hsl(var(--border));
         }
        .view-btn { 
            padding: 0.5rem 0.75rem;
            border-radius: 8px; 
            cursor: pointer; 
            border: none; 
            background: transparent; 
            color: hsl(var(--muted-foreground)); 
            transition: all 0.2s; 
            display: flex; 
            align-items: center;
         }
        .view-btn.active { 
            background: hsl(var(--card)); 
            color: hsl(var(--primary)); 
            shadow: 0 2px 4px rgba(0,0,0,0.05);
         }
        
        /* Grid View Styles */
        .product-grid-view {
             display: none;
             grid-template-columns: 
             repeat(auto-fill, minmax(280px, 1fr)); 
             gap: 1.5rem;
            
        }
        .product-grid-view.active { display: grid; }
        
        .product-card-admin { background: hsl(var(--card)); 
            border: 1px solid hsl(var(--border)); 
            border-radius: 12px; 
            overflow: hidden; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            position: relative; 
        }
        .product-card-admin:hover { 
            transform: translateY(-5px); 
            border-color: hsl(var(--primary)); 
            box-shadow: var(--shadow-glow); 
        }
        .prod-img-container { 
            height: 200px; 
            width: 100%; 
            position: relative; 
            background: hsl(var(--muted)); 
            overflow: hidden; 
        }
        .prod-img {
            width: 100%;
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.5s; }
        .product-card-admin:hover .prod-img {
            transform: scale(1.05);
         }
        
        /* List View Styles */
        .product-list-view.active { display: block; }
        .product-list-view { display: none; }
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
                        <h1 style="font-size: 1.75rem; font-weight: 800;"><?php echo __('products'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground));"><?php echo __('product_catalog_desc'); ?></p>
                    </div>
                    
                    <div style="display: flex; gap: 0.75rem; align-items: center;">
                        <div class="view-toggle">
                            <button class="view-btn active" onclick="toggleView('list')" id="listBtn"><i data-lucide="list" size="18"></i></button>
                            <button class="view-btn" onclick="toggleView('grid')" id="gridBtn"><i data-lucide="layout-grid" size="18"></i></button>
                        </div>
                        <button class="btn btn-outline"><i data-lucide="upload" size="18"></i> <?php echo __('import'); ?></button>
                        <a href="add-product.php" class="btn btn-glow"><i data-lucide="plus" size="18"></i> <?php echo __('add_product_btn'); ?></a>
                    </div>
                </div>

                <?php displayFlashMessages(); ?>

                <!-- List View (Default) -->
                <div id="listView" class="product-list-view active">
                    <div class="table-card">
                        <div class="table-header">
                            <h3 style="font-weight: 700;"><?php echo __('all_products'); ?></h3>
                            <div style="display: flex; gap: 0.5rem; width: 300px;">
                                <input type="text" placeholder="<?php echo __('search_product_name'); ?>" class="form-input" style="padding: 0.5rem 1rem;">
                            </div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th><?php echo __('product_label'); ?></th>
                                    <th><?php echo __('category_label'); ?></th>
                                    <th><?php echo __('price_label'); ?></th>
                                    <th><?php echo __('stock_label'); ?></th>
                                    <th><?php echo __('status'); ?></th>
                                    <th><?php echo __('actions_label'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($products)): ?>
                                    <tr><td colspan="6" style="text-align: center; padding: 4rem; color: hsl(var(--muted-foreground));"><?php echo __('no_products_added'); ?></td></tr>
                                <?php else: ?>
                                    <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 1rem;">
                                                <div style="width: 48px; height: 48px; border-radius: 10px; overflow: hidden; background: hsl(var(--muted));">
                                                    <img src="../assets/images/<?php echo htmlspecialchars($p['image']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div>
                                                    <div style="font-weight: 700;"><?php echo htmlspecialchars(_d($p, 'name')); ?></div>
                                                    <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground));">Ref: <?php echo $p['slug']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge" style="background: hsl(var(--muted));"><?php echo __('all_categories'); ?></span></td>
                                        <td><span style="font-weight: 700; color: hsl(var(--primary));"><?php echo formatPrice($p['price']); ?></span></td>
                                        <td>
                                            <?php if($p['stock_quantity'] <= 5 && $p['stock_quantity'] > 0): ?>
                                                <span class="badge" style="background: hsla(var(--warning), 0.1); color: hsl(var(--warning));"><?php echo $p['stock_quantity']; ?> (<?php echo __('low_stock_badge'); ?>)</span>
                                            <?php elseif($p['stock_quantity'] <= 0): ?>
                                                <span class="badge" style="background: hsla(var(--destructive), 0.1); color: hsl(var(--destructive));"><?php echo __('out_of_stock_badge'); ?></span>
                                            <?php else: ?>
                                                <span style="font-weight: 600;"><?php echo $p['stock_quantity']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($p['is_featured']): ?>
                                                <span class="badge status-delivered"><?php echo __('featured_badge'); ?></span>
                                            <?php else: ?>
                                                <span class="badge" style="background: hsl(var(--muted));"><?php echo __('normal_badge'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                                <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="btn btn-ghost btn-icon"><i data-lucide="edit-3" size="18"></i></a>
                                                <form method="POST" onsubmit="return confirm('<?php echo __('delete_product_confirm'); ?>');" style="margin: 0;">
                                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                                    <button type="submit" name="delete_product" class="btn btn-ghost btn-icon text-danger"><i data-lucide="trash-2" size="18"></i></button>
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

                <!-- Grid View -->
                <div id="gridView" class="product-grid-view">
                    <?php if(empty($products)): ?>
                        <div style="grid-column: 1/-1; text-align: center; padding: 4rem;"><?php echo __('no_products_added'); ?></div>
                    <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <div class="product-card-admin">
                            <div class="prod-img-container">
                                <img src="../assets/images/<?php echo htmlspecialchars($p['image']); ?>" class="prod-img">
                                <div style="position: absolute; top: 12px; left: 12px;">
                                    <?php if($p['is_featured']): ?>
                                        <span class="badge status-delivered"><?php echo __('featured_badge'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div style="padding: 1.25rem;">
                                <h3 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 0.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars(_d($p, 'name')); ?></h3>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                                    <div style="font-weight: 800; color: hsl(var(--primary)); font-size: 1.25rem;"><?php echo formatPrice($p['price']); ?></div>
                                    <div style="font-size: 0.85rem; color: hsl(var(--muted-foreground));"><?php echo __('stock_label'); ?>: <?php echo $p['stock_quantity']; ?></div>
                                </div>
                                <div style="display: flex; gap: 0.75rem;">
                                    <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="btn btn-outline" style="flex: 1;"><i data-lucide="edit-3" size="16"></i> <?php echo __('edit_btn'); ?></a>
                                    <form method="POST" onsubmit="return confirm('<?php echo __('delete_btn'); ?>?');" style="margin: 0;">
                                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                        <button type="submit" name="delete_product" class="btn btn-outline btn-icon" style="color: hsl(var(--destructive)); border-color: hsla(var(--destructive), 0.2);"><i data-lucide="trash-2" size="16"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
    <script>
        function toggleView(view) {
            const listBtn = document.getElementById('listBtn');
            const gridBtn = document.getElementById('gridBtn');
            const listView = document.getElementById('listView');
            const gridView = document.getElementById('gridView');
            
            if (view === 'list') {
                listBtn.classList.add('active');
                gridBtn.classList.remove('active');
                listView.classList.add('active');
                gridView.classList.remove('active');
            } else {
                listBtn.classList.remove('active');
                gridBtn.classList.add('active');
                listView.classList.remove('active');
                gridView.classList.add('active');
            }
        }
    </script>
</body>
</html>
