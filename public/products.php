<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Filter Logic
$whereClause = "1=1";
$params = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $whereClause .= " AND name LIKE ?";
    $params[] = "%" . $_GET['search'] . "%";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $slug = $_GET['category'];
    $catStmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
    $catStmt->execute([$slug]);
    $catId = $catStmt->fetchColumn();
    if ($catId) {
        $whereClause .= " AND category_id = ?";
        $params[] = $catId;
    }
}

if (isset($_GET['min_price']) && is_numeric($_GET['min_price'])) {
    $whereClause .= " AND price >= ?";
    $params[] = $_GET['min_price'];
}

if (isset($_GET['max_price']) && is_numeric($_GET['max_price'])) {
    $whereClause .= " AND price <= ?";
    $params[] = $_GET['max_price'];
}

// Fetch products
try {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, c.name_en as category_name_en 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE $whereClause 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    // Fallback if translations columns are missing
    $stmt = $pdo->prepare("SELECT * FROM products WHERE $whereClause ORDER BY created_at DESC");
    $stmt->execute($params);
    $products = $stmt->fetchAll();
}

// Fetch categories for sidebar
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('shop'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .filter-sidebar { align-self: start; }
        @media(max-width: 768px) {
            .grid[style*="280px 1fr"] { grid-template-columns: 1fr !important; }
            .hidden-mobile { display: none; }
        }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <div class="container" style="padding-top: 2rem;">
        
        <!-- Breadcrumb -->
        <div class="text-sm text-muted-foreground mb-6">
            <a href="index.php"><?php echo __('home'); ?></a> <span class="mx-2"><?php echo $lang_data['dir'] == 'rtl' ? '‹' : '›'; ?></span> <span class="font-bold text-foreground"><?php echo __('shop'); ?></span>
        </div>

        <div class="grid gap-8" style="grid-template-columns: 280px 1fr; align-items: start;">
            
            <!-- Filter Sidebar -->
            <aside class="filter-sidebar sticky top-24 hidden-mobile">
                <div class="filter-card">
                    <div class="filter-section">
                        <div class="filter-title"><?php echo __('search_title'); ?> <i data-lucide="search" size="18"></i></div>
                        <form action="" method="GET">
                            <input type="text" name="search" class="search-input w-full" placeholder="<?php echo __('search_placeholder'); ?>" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                        </form>
                    </div>

                    <div class="filter-section">
                        <div class="filter-title"><?php echo __('categories_title'); ?> <i data-lucide="chevron-down" size="18"></i></div>
                        <ul class="space-y-2">
                            <li>
                                <a href="products.php" class="<?php echo !isset($_GET['category']) ? 'font-bold text-primary' : ''; ?> block py-1"><?php echo __('all_categories'); ?></a>
                            </li>
                            <?php foreach($categories as $cat): ?>
                            <li>
                                <a href="products.php?category=<?php echo $cat['slug']; ?>" class="<?php echo (isset($_GET['category']) && $_GET['category'] == $cat['slug']) ? 'font-bold text-primary' : 'text-muted-foreground'; ?> block py-1 hover:text-primary">
                                    <?php echo htmlspecialchars(_d($cat, 'name')); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="filter-section">
                        <div class="filter-title"><?php echo __('price_range'); ?></div>
                        <form action="" method="GET"> 
                            <?php if(isset($_GET['category'])): ?><input type="hidden" name="category" value="<?php echo $_GET['category']; ?>"><?php endif; ?>
                            <div class="flex gap-2 mb-2">
                                <input type="number" name="min_price" placeholder="<?php echo __('from'); ?>" class="form-input w-full" style="width: 100%; padding: 0.5rem; border-radius: 6px; border: 1px solid var(--border);" value="<?php echo $_GET['min_price'] ?? ''; ?>">
                                <input type="number" name="max_price" placeholder="<?php echo __('to'); ?>" class="form-input w-full" style="width: 100%; padding: 0.5rem; border-radius: 6px; border: 1px solid var(--border);" value="<?php echo $_GET['max_price'] ?? ''; ?>">
                            </div>
                            <button type="submit" class="btn btn-outline w-full" style="width: 100%;"><?php echo __('apply_coupon'); ?></button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Products Grid -->
            <main>
                <!-- Toolbar -->
                <div class="flex justify-between items-center mb-6 bg-card p-4 rounded-xl border">
                    <div class="text-sm font-medium"><?php echo __('showing'); ?> <b><?php echo count($products); ?></b> <?php echo __('products_count'); ?></div>
                    <div class="flex gap-2">
                        <select class="form-select" style="padding: 0.5rem; border-radius: 6px; border: 1px solid var(--border); background: transparent;">
                            <option><?php echo __('sort_latest'); ?></option>
                            <option><?php echo __('sort_price_low'); ?></option>
                            <option><?php echo __('sort_price_high'); ?></option>
                        </select>
                        <div class="flex gap-1 bg-muted p-1 rounded-lg">
                            <button class="btn btn-icon btn-ghost w-8 h-8 bg-white shadow-sm"><i data-lucide="grid" size="16"></i></button>
                            <button class="btn btn-icon btn-ghost w-8 h-8"><i data-lucide="list" size="16"></i></button>
                        </div>
                    </div>
                </div>

                <?php if (empty($products)): ?>
                    <div class="text-center py-12">
                        <i data-lucide="package-open" size="64" class="mx-auto text-muted-foreground mb-4"></i>
                        <h3 class="text-xl font-bold mb-2"><?php echo __('no_products'); ?></h3>
                        <p class="text-muted-foreground"><?php echo __('no_products_desc'); ?></p>
                    </div>
                <?php else: ?>
                    <div class="grid gap-6" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
                        <?php foreach ($products as $product): ?>
                            <?php include 'partials/product_card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <style>
        .filter-sidebar { align-self: start; }
        @media(max-width: 768px) {
            .grid[style*="280px 1fr"] { grid-template-columns: 1fr !important; }
            .hidden-mobile { display: none; }
        }
    </style>
</body>
</html>
