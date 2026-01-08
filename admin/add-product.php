<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$errors = [];
$success = '';

// Get categories for dropdown
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $name = sanitizeInput($_POST['name']);
    $name_en = sanitizeInput($_POST['name_en']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = $_POST['description'];
    $description_en = $_POST['description_en'];
    $category_id = intval($_POST['category_id']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($name)) $errors[] = __('name_required');
    if ($price <= 0) $errors[] = __('price_required');
    if ($category_id <= 0) $errors[] = __('category_required');

    $image_name = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid('prod_') . "." . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $new_filename)) {
                $image_name = $new_filename;
            } else {
                $errors[] = __('image_upload_error');
            }
        } else {
            $errors[] = __('unsupported_image');
        }
    }

    if (empty($errors)) {
        try {
            $slug = createSlug($name_en ?: $name) . '-' . uniqid();
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, name_en, slug, description, description_en, price, stock_quantity, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $name, $name_en, $slug, $description, $description_en, $price, $stock, $image_name, $is_featured]);
            
            setFlashMessage('success', __('category_added') . ': ' . $name);
            redirect('products.php');
        } catch (PDOException $e) {
            $errors[] = __('db_error') . ": " . $e->getMessage();
        }
    }
}

function createSlug($str) {
    if (preg_match('/[A-Za-z0-9]/', $str)) {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $str)));
    }
    return bin2hex(random_bytes(5));
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('new_product'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .form-section { background: white; border-radius: 16px; padding: 2rem; border: 1px solid hsl(var(--border)); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .input-group { margin-bottom: 1.5rem; }
        .input-group label { display: block; font-weight: 700; font-size: 0.9rem; margin-bottom: 0.6rem; color: hsl(var(--foreground)); }
        .form-control { width: 100%; padding: 0.8rem 1rem; border: 1.5px solid hsl(var(--border)); border-radius: 12px; font-size: 0.95rem; transition: all 0.2s; background: #f8fafc; }
        .form-control:focus { outline: none; border-color: hsl(var(--primary)); background: white; box-shadow: 0 0 0 4px hsla(var(--primary), 0.1); }
        .upload-area { border: 2px dashed hsl(var(--border)); border-radius: 16px; padding: 2.5rem; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; overflow: hidden; background: #f8fafc; }
        .upload-area:hover { border-color: hsl(var(--primary)); background: #eff6ff; }
        #preview-container { margin-top: 1rem; position: relative; display: none; }
        #image-preview { width: 100%; max-height: 250px; object-fit: cover; border-radius: 12px; }
        .remove-img { position: absolute; top: 8px; inset-inline-end: 8px; background: rgba(239, 68, 68, 0.9); color: white; border: none; border-radius: 8px; padding: 4px 8px; cursor: pointer; font-size: 0.8rem; }
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .4s; border-radius: 24px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; inset-inline-start: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: hsl(var(--primary)); }
        input:checked + .slider:before { transform: translateX(calc(20px * var(--dir-sign, 1))); }
        [dir="rtl"] { --dir-sign: -1; }
        [dir="ltr"] { --dir-sign: 1; }
    </style>
</head>
<body>

    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content-wrapper">
                <form method="POST" enctype="multipart/form-data" id="addProductForm">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
                        <div>
                            <h1 style="font-size: 2rem; font-weight: 900; letter-spacing: -0.02em;"><?php echo __('new_product'); ?></h1>
                            <p style="color: hsl(var(--muted-foreground)); font-size: 1rem;"><?php echo __('product_catalog_desc'); ?></p>
                        </div>
                        <div style="display: flex; gap: 0.75rem;">
                            <a href="products.php" class="btn btn-outline" style="border-radius: 12px; padding: 0.8rem 1.5rem;"><?php echo __('cancel_btn'); ?></a>
                            <button type="submit" name="save_product" class="btn btn-glow" style="border-radius: 12px; padding: 0.8rem 2rem;">
                                <i data-lucide="plus"></i> <?php echo __('publish_product'); ?>
                            </button>
                        </div>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 1.25rem; border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem;">
                            <i data-lucide="alert-circle"></i>
                            <ul style="margin: 0; list-style: none; padding: 0;">
                                <?php foreach($errors as $err) echo "<li>$err</li>"; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
                        <!-- Information Grid -->
                        <div style="display: flex; flex-direction: column; gap: 2rem;">
                            <div class="form-section">
                                <h3 style="font-weight: 800; margin-bottom: 1.5rem; color: hsl(var(--foreground));"><?php echo __('general_info'); ?></h3>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                                    <div class="input-group">
                                        <label><?php echo __('product_name_ar'); ?></label>
                                        <input type="text" name="name" class="form-control" placeholder="<?php echo __('product_name_placeholder'); ?>" required>
                                    </div>
                                    <div class="input-group">
                                        <label><?php echo __('product_name_en'); ?></label>
                                        <input type="text" name="name_en" class="form-control" placeholder="example: Wireless Headphones Pro">
                                    </div>
                                </div>

                                <div class="input-group">
                                    <label><?php echo __('product_desc_ar'); ?></label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="<?php echo __('product_desc_placeholder'); ?>"></textarea>
                                </div>

                                <div class="input-group">
                                    <label><?php echo __('product_desc_en'); ?></label>
                                    <textarea name="description_en" class="form-control" rows="4" placeholder="Write description in English..."></textarea>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 style="font-weight: 800; margin-bottom: 1.5rem; color: hsl(var(--foreground));"><?php echo __('pricing_stock'); ?></h3>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                                    <div class="input-group">
                                        <label><?php echo __('price_label'); ?> (<?php echo __('currency_sar'); ?>)</label>
                                        <input type="number" name="price" step="0.01" class="form-control" placeholder="0.00" required>
                                    </div>
                                    <div class="input-group">
                                        <label><?php echo __('stock_label'); ?></label>
                                        <input type="number" name="stock" class="form-control" value="0" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Organization & Image -->
                        <div style="display: flex; flex-direction: column; gap: 2rem;">
                            <div class="form-section">
                                <h3 style="font-weight: 800; margin-bottom: 1.5rem; color: hsl(var(--foreground));"><?php echo __('product_image'); ?></h3>
                                <div class="upload-area" onclick="document.getElementById('imgInput').click()">
                                    <div id="upload-placeholder">
                                        <div style="width: 56px; height: 56px; background: hsla(217, 91%, 60%, 0.1); color: hsl(var(--primary)); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                            <i data-lucide="image-plus" size="28"></i>
                                        </div>
                                        <p style="font-weight: 700; margin-bottom: 0.25rem;"><?php echo __('upload_click'); ?></p>
                                        <p style="font-size: 0.8rem; color: hsl(var(--muted-foreground));">PNG, JPG, WebP up to 5MB</p>
                                    </div>
                                    <input type="file" name="image" id="imgInput" style="display: none;" accept="image/*" onchange="previewImage(this)">
                                    
                                    <div id="preview-container">
                                        <img id="image-preview" src="#">
                                        <button type="button" class="remove-img" onclick="removeImage(event)"><i data-lucide="x" size="14"></i> <?php echo __('remove'); ?></button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 style="font-weight: 800; margin-bottom: 1.5rem; color: hsl(var(--foreground));"><?php echo __('category_visibility'); ?></h3>
                                <div class="input-group">
                                    <label><?php echo __('category_label'); ?></label>
                                    <select name="category_id" class="form-control" required style="cursor: pointer;">
                                        <option value=""><?php echo __('view_all'); ?>...</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div style="display: flex; align-items: center; justify-content: space-between; background: #f8fafc; padding: 1rem; border-radius: 12px; margin-top: 1rem;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 36px; height: 36px; background: #fef3c7; color: #d97706; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <i data-lucide="sparkles" size="18"></i>
                                        </div>
                                        <div>
                                            <p style="font-weight: 700; font-size: 0.85rem;"><?php echo __('featured_product'); ?></p>
                                            <p style="font-size: 0.75rem; color: hsl(var(--muted-foreground));"><?php echo __('featured_desc'); ?></p>
                                        </div>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="is_featured">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
    
    <script>
    function previewImage(input) {
        const container = document.getElementById('preview-container');
        const placeholder = document.getElementById('upload-placeholder');
        const preview = document.getElementById('image-preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.style.display = 'block';
                placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage(e) {
        e.stopPropagation();
        const input = document.getElementById('imgInput');
        const container = document.getElementById('preview-container');
        const placeholder = document.getElementById('upload-placeholder');
        
        input.value = '';
        container.style.display = 'none';
        placeholder.style.display = 'block';
    }
    </script>
</body>
</html>

