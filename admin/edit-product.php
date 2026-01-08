<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

if (!isset($_GET['id'])) redirect('products.php');
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) redirect('products.php');

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = sanitizeInput($_POST['description']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    if (empty($name) || $price <= 0) $errors[] = "بيانات غير صالحة.";

    $image_name = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), $allowed)) {
            $new_filename = uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $new_filename)) $image_name = $new_filename;
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock_quantity = ?, image = ?, is_featured = ? WHERE id = ?");
            $stmt->execute([$name, $description, $price, $stock, $image_name, $is_featured, $id]);
            // تحديث المتغير لعرض البيانات الجديدة
            $product = array_merge($product, compact('name', 'description', 'price', 'stock_quantity', 'image_name', 'is_featured'));
            $product['image'] = $image_name;
            $success = "تم التحديث بنجاح!";
        } catch (PDOException $e) {
            $errors[] = "خطأ: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل منتج - لوحة التحكم</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content-wrapper animate-slide-up">
                <form method="POST" enctype="multipart/form-data">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl">تعديل: <?php echo htmlspecialchars($product['name']); ?></h1>
                            <p class="text-muted text-sm">تحديث بيانات المنتج والمخزون</p>
                        </div>
                        <div class="flex gap-4">
                            <a href="products.php" class="btn btn-outline">إلغاء</a>
                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        </div>
                    </div>

                    <?php if ($success): ?>
                        <div class="card mb-6" style="background-color: hsla(var(--success), 0.1); border-color: hsl(var(--success)); color: hsl(var(--success)); padding: 1rem;">
                            <i data-lucide="check-circle" style="display:inline; width:20px; vertical-align:middle;"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
                        <div class="card">
                            <h3 class="mb-6 font-bold">المعلومات الأساسية</h3>
                            
                            <div class="mb-6">
                                <label class="block text-sm font-medium mb-2">اسم المنتج</label>
                                <input type="text" name="name" class="form-input" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium mb-2">الوصف</label>
                                <textarea name="description" class="form-input" rows="6"><?php echo htmlspecialchars($product['description']); ?></textarea>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                            <div class="card">
                                <h3 class="mb-4 font-bold">التسعير والمخزون</h3>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium mb-2">السعر الأساسي</label>
                                    <div style="position: relative;">
                                        <input type="number" name="price" step="0.01" class="form-input" value="<?php echo $product['price']; ?>" required>
                                        <span style="position: absolute; left: 1rem; top: 0.75rem; color: hsl(var(--text-muted));">ر.س</span>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium mb-2">الكمية</label>
                                    <input type="number" name="stock" class="form-input" value="<?php echo $product['stock_quantity']; ?>" required>
                                </div>
                            </div>

                            <div class="card">
                                <h3 class="mb-4 font-bold">الوسائط</h3>
                                <div class="mb-4 text-center">
                                    <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" style="max-width: 100%; border-radius: var(--radius); border: 1px solid hsl(var(--border));">
                                </div>
                                <div style="border: 2px dashed hsl(var(--border)); border-radius: var(--radius); padding: 1rem; text-align: center; cursor: pointer;" onclick="document.getElementById('imgInput').click()">
                                    <span class="text-sm text-primary">تغيير الصورة</span>
                                    <input type="file" name="image" id="imgInput" style="display: none;" accept="image/*">
                                </div>
                            </div>

                            <div class="card">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" name="is_featured" id="feat" style="width: 1rem; height: 1rem;" <?php echo ($product['is_featured']) ? 'checked' : ''; ?>>
                                    <label for="feat" style="cursor: pointer;">تمييز المنتج</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>
