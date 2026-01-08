<?php
require_once '../includes/config.php';

echo "<h1>بدء زراعة البيانات (Seeding)...</h1>";

try {
    // 1. إضافة الأقسام
    echo "<p>جاري إضافة الأقسام...</p>";
    $categories = [
        ['name' => 'هواتف ذكية', 'slug' => 'smartphones', 'desc' => 'أحدث الهواتف الذكية من جميع الماركات'],
        ['name' => 'لابتوبات', 'slug' => 'laptops', 'desc' => 'أجهزة لابتوب للألعاب والعمل'],
        ['name' => 'سماعات', 'slug' => 'headphones', 'desc' => 'سماعات رأس وسماعات أذن عالية الجودة'],
        ['name' => 'ساعات ذكية', 'slug' => 'smartwatches', 'desc' => 'ساعات ذكية وأساور رياضية'],
        ['name' => 'إكسسوارات', 'slug' => 'accessories', 'desc' => 'شواحن، كفرات، وحمايات شاشة']
    ];

    $catStmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)");
    foreach ($categories as $cat) {
        $catStmt->execute([$cat['name'], $cat['slug'], $cat['desc']]);
    }
    
    // جلب الـ ID للأقسام
    $catIds = [];
    $stmt = $pdo->query("SELECT id, slug FROM categories");
    while ($row = $stmt->fetch()) {
        $catIds[$row['slug']] = $row['id'];
    }

    // 2. إضافة المنتجات
    echo "<p>جاري إضافة المنتجات...</p>";
    $products = [
        [
            'name' => 'iPhone 15 Pro Max',
            'slug' => 'iphone-15-pro-max',
            'desc' => 'أحدث هاتف من آبل، شريحة A17 Pro، تيتانيوم، كاميرا بدقة 48 ميجابكسل.',
            'price' => 4899.00,
            'stock' => 15,
            'image' => 'default.jpg', // في الواقع نحتاج صور حقيقية، سأستخدم الافتراضية مؤقتاً
            'featured' => 1,
            'cat' => 'smartphones'
        ],
        [
            'name' => 'Samsung Galaxy S24 Ultra',
            'slug' => 'samsung-s24-ultra',
            'desc' => 'هاتف سامسونج الرائد مع قلم S-Pen وميزات الذكاء الاصطناعي.',
            'price' => 4599.00,
            'stock' => 20,
            'image' => 'default.jpg',
            'featured' => 1,
            'cat' => 'smartphones'
        ],
        [
            'name' => 'MacBook Pro 14 M3',
            'slug' => 'macbook-pro-14-m3',
            'desc' => 'لابتوب أبل الخارق بمعالج M3 الجديد، شاشة XDR ورام 16 جيجابايت.',
            'price' => 7200.00,
            'stock' => 5,
            'image' => 'default.jpg',
            'featured' => 1,
            'cat' => 'laptops'
        ],
        [
            'name' => 'Sony WH-1000XM5',
            'slug' => 'sony-wh-1000xm5',
            'desc' => 'أفضل سماعة عازلة للضوضاء في السوق، بطارية تدوم 30 ساعة.',
            'price' => 1299.00,
            'stock' => 30,
            'image' => 'default.jpg',
            'featured' => 0,
            'cat' => 'headphones'
        ],
        [
            'name' => 'Apple Watch Series 9',
            'slug' => 'apple-watch-series-9',
            'desc' => 'ساعة أبل الجيل التاسع، تدعم النقر المزدوج وشاشة أكثر سطوعاً.',
            'price' => 1799.00,
            'stock' => 12,
            'image' => 'default.jpg',
            'featured' => 1,
            'cat' => 'smartwatches'
        ],
        [
            'name' => 'Anker PowerBank 20000mAh',
            'slug' => 'anker-powerbank-20000',
            'desc' => 'شاحن متنقل بسعة ضخمة وشحن سريع بقوة 45 واط.',
            'price' => 199.00,
            'stock' => 50,
            'image' => 'default.jpg',
            'featured' => 0,
            'cat' => 'accessories'
        ],
        [
            'name' => 'Dell XPS 13 Plus',
            'slug' => 'dell-xps-13-plus',
            'desc' => 'لابتوب ويندوز بتصميم مستقبلي وشاشة OLED رائعة.',
            'price' => 6500.00,
            'stock' => 3,
            'image' => 'default.jpg',
            'featured' => 0,
            'cat' => 'laptops'
        ],
        [
            'name' => 'AirPods Pro 2',
            'slug' => 'airpods-pro-2',
            'desc' => 'سماعات أبل اللاسلكية مع عزل ضوضاء محسن ومنفذ USB-C.',
            'price' => 949.00,
            'stock' => 25,
            'image' => 'default.jpg',
            'featured' => 1,
            'cat' => 'headphones'
        ]
    ];

    $prodStmt = $pdo->prepare("INSERT IGNORE INTO products (category_id, name, slug, description, price, stock_quantity, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($products as $p) {
        $catId = $catIds[$p['cat']] ?? 1; // الافتراضي 1 إذا لم يوجد
        $prodStmt->execute([
            $catId,
            $p['name'],
            $p['slug'],
            $p['desc'],
            $p['price'],
            $p['stock'],
            $p['image'],
            $p['featured']
        ]);
    }

    echo "<h2 style='color: green;'>تم إضافة المنتجات والأقسام بنجاح! ✅</h2>";
    echo "<p>يمكنك الآن زيارة <a href='index.php'>الصفحة الرئيسية</a> أو <a href='../admin/products.php'>لوحة التحكم</a>.</p>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>حدث خطأ: " . $e->getMessage() . "</h2>";
}
?>
