<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    redirect('products.php');
}

$id = intval($_GET['id']);
// جلب بيانات المنتج مع اسم الفئة
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.name_en as category_name_en 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// جلب منتجات ذات صلة
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category_id'], $id]);
$related_products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(_d($product, 'name')); ?> - <?php echo __('home'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'IBM Plex Sans Arabic', 'Outfit', sans-serif; }
        .product-glass-card {
            background: var(--card-glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        /* Handle LTR for English */
        [dir="ltr"] .ml-3 { margin-right: 0.75rem; margin-left: 0; }
        [dir="ltr"] .mr-3 { margin-left: 0.75rem; margin-right: 0; }
        [dir="ltr"] .border-l { border-right-width: 1px; border-left-width: 0; }
        [dir="ltr"] .pl-4 { padding-right: 1rem; padding-left: 0; }
        [dir="ltr"] .ml-4 { margin-right: 1rem; margin-left: 0; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/nav.php'; ?>

    <main class="container py-12">
        <!-- Breadcrumbs -->
        <div class="breadcrumb-pill">
            <a href="index.php" class="text-muted-foreground hover:text-primary transition"><?php echo __('home'); ?></a>
            <span class="mx-3 opacity-30">/</span>
            <a href="products.php" class="text-muted-foreground hover:text-primary transition"><?php echo __('shop'); ?></a>
            <span class="mx-3 opacity-30">/</span>
            <span class="font-bold text-foreground"><?php echo htmlspecialchars(_d($product, 'name')); ?></span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-20">
            <!-- Product Visials (Left side) -->
            <div class="lg:col-span-4">
                <div class="sticky top-24">
                    <div class="main-img-container mb-6 aspect-square flex items-center justify-center" style="max-height: 500px;">
                        <img id="main-image" src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="max-w-full max-h-full object-contain p-4">
                    </div>
                </div>
            </div>

            <!-- Product Details (Right side) -->
            <div class="lg:col-span-8">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <?php echo htmlspecialchars(_d($product, 'category_name')); ?>
                    </span>
                    <?php if($product['is_featured']): ?>
                    <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                        <i data-lucide="sparkles" size="12"></i> <?php echo $current_lang == 'ar' ? 'متميز' : 'Featured'; ?>
                    </span>
                    <?php endif; ?>
                </div>

                <h1 class="text-4xl lg:text-5xl font-black mb-6 text-slate-900 leading-tight">
                    <?php echo htmlspecialchars(_d($product, 'name')); ?>
                </h1>

                <div class="flex items-center gap-6 mb-8 pb-8 border-b border-slate-200">
                    <div>
                        <div class="text-slate-400 text-xs uppercase font-bold mb-1"><?php echo __('price_label'); ?></div>
                        <div class="text-4xl font-black text-primary tracking-tighter"><?php echo formatPrice($product['price']); ?></div>
                    </div>
                    <div class="h-12 w-px bg-slate-200"></div>
                    <div>
                        <div class="text-slate-400 text-xs uppercase font-bold mb-1"><?php echo __('rating_label'); ?></div>
                        <div class="flex items-center gap-2">
                             <div class="flex text-amber-400">
                                <i data-lucide="star" size="18" fill="currentColor"></i>
                                <i data-lucide="star" size="18" fill="currentColor"></i>
                                <i data-lucide="star" size="18" fill="currentColor"></i>
                                <i data-lucide="star" size="18" fill="currentColor"></i>
                                <i data-lucide="star-half" size="18" fill="currentColor"></i>
                             </div>
                             <span class="text-slate-600 font-bold">4.8</span>
                        </div>
                    </div>
                </div>

                <!-- Action Form -->
                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-8">
                        <label class="text-slate-400 text-xs uppercase font-bold mb-3 block"><?php echo __('quantity'); ?></label>
                        <div class="flex items-center gap-4 bg-white border border-slate-200 w-fit p-1.5 rounded-2xl">
                            <button type="button" onclick="decrementQty()" class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-slate-100 transition">
                                <i data-lucide="minus" size="16"></i>
                            </button>
                            <input type="number" name="quantity" id="qty-input" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" 
                                   class="w-12 text-center font-bold text-lg bg-transparent border-none focus:ring-0">
                            <button type="button" onclick="incrementQty()" class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-slate-100 transition">
                                <i data-lucide="plus" size="16"></i>
                            </button>
                        </div>
                    </div>

                    <div class="action-btns mb-10">
                        <button type="submit" class="btn btn-glow h-16 rounded-2xl text-lg font-black" <?php echo $product['stock_quantity'] == 0 ? 'disabled' : ''; ?>>
                            <i data-lucide="shopping-basket" class="<?php echo $current_lang == 'ar' ? 'ml-3' : 'mr-3'; ?>"></i> <?php echo __('add_to_cart'); ?>
                        </button>
                        
                        <?php 
                        $in_wishlist = isset($_SESSION['wishlist']) && in_array($product['id'], $_SESSION['wishlist']);
                        ?>
                        <div class="flex items-center gap-3">
                            <a href="wishlist.php?add=<?php echo $product['id']; ?>" 
                               class="h-16 w-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center hover:bg-rose-50 hover:border-rose-200 transition group <?php echo $in_wishlist ? 'bg-rose-50 border-rose-200' : ''; ?>"
                               title="<?php echo $in_wishlist ? __('wishlist') : __('add_to_wishlist'); ?>">
                                <i data-lucide="heart" class="<?php echo $in_wishlist ? 'text-rose-500 fill-rose-500' : 'text-slate-400'; ?> group-hover:text-rose-500 group-hover:fill-rose-500"></i>
                            </a>
                            <button type="button" class="h-16 w-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center hover:bg-primary/5 hover:border-primary/20 transition group">
                                <i data-lucide="share-2" class="text-slate-400 group-hover:text-primary"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Trust Badges -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 pt-10 border-t border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-50 text-green-600 rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="truck" size="20"></i>
                        </div>
                        <div class="text-sm font-bold text-slate-700 leading-tight"><?php echo __('fast_shipping'); ?></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" size="20"></i>
                        </div>
                        <div class="text-sm font-bold text-slate-700 leading-tight"><?php echo __('warranty_2yr'); ?></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="lock" size="20"></i>
                        </div>
                        <div class="text-sm font-bold text-slate-700 leading-tight"><?php echo __('secure_payment_badge'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Tabs -->
        <div class="mb-20">
            <div class="flex border-b border-slate-200 gap-8 mb-8 overflow-x-auto">
                <button class="tab-btn active" data-tab="description"><?php echo __('description_tab'); ?></button>
                <button class="tab-btn" data-tab="specs"><?php echo __('tech_specs_tab'); ?></button>
                <button class="tab-btn" data-tab="reviews"><?php echo __('reviews_tab'); ?> (0)</button>
            </div>
            
            <div class="product-glass-card p-8 lg:p-12 min-h-[300px]">
                <!-- Description Tab -->
                <div id="tab-description" class="tab-content">
                    <h3 class="text-2xl font-black mb-6 text-slate-900"><?php echo __('description_tab'); ?></h3>
                    <div class="prose prose-slate max-w-none text-slate-600 text-lg leading-relaxed">
                        <?php echo nl2br(htmlspecialchars(_d($product, 'description'))); ?>
                    </div>
                </div>

                <!-- Specs Tab -->
                <div id="tab-specs" class="tab-content hidden">
                    <h3 class="text-2xl font-black mb-6 text-slate-900"><?php echo __('tech_specs_tab'); ?></h3>
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 italic text-slate-500 text-center">
                        <?php echo __('no_specs_available'); ?>
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div id="tab-reviews" class="tab-content hidden">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-2xl font-black text-slate-900"><?php echo __('reviews_tab'); ?></h3>
                        <button class="btn btn-outline btn-sm rounded-xl"><?php echo __('add_review_btn'); ?></button>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-10 border border-slate-100 text-center">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                            <i data-lucide="star" class="text-slate-300"></i>
                        </div>
                        <p class="text-slate-500"><?php echo __('no_reviews_available'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-black text-slate-900"><?php echo __('related_products'); ?></h2>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($related_products as $rel_prod): ?>
                    <?php 
                    $original_product = $product;
                    $product = $rel_prod; 
                    include 'partials/product_card.php'; 
                    $product = $original_product;
                    ?>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        // Quantity Logic
        const qtyInput = document.getElementById('qty-input');
        function incrementQty() {
            const max = parseInt(qtyInput.getAttribute('max'));
            if (parseInt(qtyInput.value) < max) {
                qtyInput.value = parseInt(qtyInput.value) + 1;
            }
        }
        function decrementQty() {
            if (parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
            }
        }

        // Tab Switching
        const tabs = document.querySelectorAll('.tab-btn');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');
                
                // Update buttons
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                // Update content
                contents.forEach(content => {
                    if (content.id === `tab-${target}`) {
                        content.classList.remove('hidden');
                    } else {
                        content.classList.add('hidden');
                    }
                });
            });
        });
    </script>
</body>
</html>

