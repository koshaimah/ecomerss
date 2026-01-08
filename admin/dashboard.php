<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// جلب الإحصائيات
$total_sales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?: 0;
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// بيانات المبيعات الأسبوعية (آخر 7 أيام)
$weekly_sales = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m-%d') as date, SUM(total_amount) as total 
    FROM orders 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND status != 'cancelled'
    GROUP BY DATE(created_at) 
    ORDER BY DATE(created_at) ASC
")->fetchAll(PDO::FETCH_KEY_PAIR);

// ملء أيام الأسبوع الفارغة
$last_7_days = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $last_7_days[$date] = $weekly_sales[$date] ?? 0;
}

// بيانات المبيعات الشهرية (6 أشهر)
$monthly_sales_data = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%b') as month, SUM(total_amount) as total 
    FROM orders 
    WHERE created_at > DATE_SUB(NOW(), INTERVAL 6 MONTH) AND status != 'cancelled'
    GROUP BY month 
    ORDER BY created_at ASC
")->fetchAll(PDO::FETCH_KEY_PAIR);

// المنتجات الأكثر طلباً
$top_products = $pdo->query("
    SELECT p.name, SUM(oi.quantity) as total_qty
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
    GROUP BY p.id
    ORDER BY total_qty DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_KEY_PAIR);

// بيانات الفئات
$category_data = $pdo->query("SELECT c.name, COUNT(p.id) as count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.name")->fetchAll(PDO::FETCH_KEY_PAIR);
if(empty($category_data)) $category_data = ['لا توجد فئات' => 1];

// بيانات حالات الطلب
$order_status_data = $pdo->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
if(empty($order_status_data)) $order_status_data = ['بدون طلبات' => 0];

// جلب أحدث الطلبات
$recent_orders = $pdo->query("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('admin_panel'); ?> - <?php echo __('admin_overview'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .premium-stat { position: relative; overflow: hidden; background: linear-gradient(135deg, hsl(var(--card)), hsla(var(--card), 0.8)); border: 1px solid hsla(var(--primary), 0.1); }
        .premium-stat::after { content: ''; position: absolute; top: 0; right: 0; width: 100px; height: 100px; background: radial-gradient(circle, hsla(var(--primary), 0.05) 0%, transparent 70%); border-radius: 50%; transform: translate(30%, -30%); }
        .trend-up { color: #10b981; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 2px; }
        .trend-down { color: #ef4444; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 2px; }
    </style>
</head>
<body>

    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content-wrapper animate-fade-in">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
                    <div>
                        <h1 style="font-size: 2rem; font-weight: 900; letter-spacing: -0.02em;"><?php echo __('admin_panel'); ?></h1>
                        <p style="color: hsl(var(--muted-foreground)); font-size: 1rem;"><?php echo __('welcome_admin'); ?></p>
                    </div>
                    <div style="display: flex; gap: 0.75rem;">
                        <button class="btn btn-outline" style="border-radius: 12px; padding: 0.75rem 1.5rem;"><i data-lucide="download-cloud" size="18"></i> <?php echo __('full_report'); ?></button>
                        <a href="add-product.php" class="btn btn-glow" style="border-radius: 12px; padding: 0.75rem 1.5rem;"><i data-lucide="plus" size="18"></i> <?php echo __('new_product'); ?></a>
                    </div>
                </div>
                
                <!-- Stats Grid matching the image style -->
                <div class="stats-grid">
                    <div class="stat-card premium-stat" style="background: white; border: 1px solid #edf2f7; border-top: 5px solid #10b981; flex-direction: column; align-items: flex-start; gap: 0.5rem; padding: 1.25rem;">
                        <div style="width: 100%; display: flex; justify-content: space-between; align-items: flex-start;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: hsla(142, 70%, 45%, 0.1); color: #10b981; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="banknote" size="22"></i>
                            </div>
                        </div>
                        <div style="width: 100%; text-align: <?php echo $current_lang == 'ar' ? 'right' : 'left'; ?>; margin-top: 0.5rem;">
                            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;"><?php echo __('total_sales'); ?></div>
                            <div style="font-size: 1.5rem; font-weight: 900; color: #1e293b; margin-top: 0.25rem; font-family: 'Inter', sans-serif;"><?php echo formatPrice($total_sales); ?></div>
                        </div>
                    </div>

                    <div class="stat-card premium-stat" style="background: white; border: 1px solid #edf2f7; border-top: 5px solid #3b82f6; flex-direction: column; align-items: flex-start; gap: 0.5rem; padding: 1.25rem;">
                        <div style="width: 100%; display: flex; justify-content: space-between; align-items: flex-start;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: hsla(217, 91%, 60%, 0.1); color: #3b82f6; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="shopping-bag" size="22"></i>
                            </div>
                        </div>
                        <div style="width: 100%; text-align: <?php echo $current_lang == 'ar' ? 'right' : 'left'; ?>; margin-top: 0.5rem;">
                            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;"><?php echo __('total_orders'); ?></div>
                            <div style="font-size: 1.5rem; font-weight: 900; color: #1e293b; margin-top: 0.25rem;"><?php echo $total_orders; ?></div>
                        </div>
                    </div>

                    <div class="stat-card premium-stat" style="background: white; border: 1px solid #edf2f7; border-top: 5px solid #8b5cf6; flex-direction: column; align-items: flex-start; gap: 0.5rem; padding: 1.25rem;">
                        <div style="width: 100%; display: flex; justify-content: space-between; align-items: flex-start;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: hsla(262, 83%, 58%, 0.1); color: #8b5cf6; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="users" size="22"></i>
                            </div>
                        </div>
                        <div style="width: 100%; text-align: <?php echo $current_lang == 'ar' ? 'right' : 'left'; ?>; margin-top: 0.5rem;">
                            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;"><?php echo __('active_customers'); ?></div>
                            <div style="font-size: 1.5rem; font-weight: 900; color: #1e293b; margin-top: 0.25rem;"><?php echo $total_users; ?></div>
                        </div>
                    </div>

                    <div class="stat-card premium-stat" style="background: white; border: 1px solid #edf2f7; border-top: 5px solid #f59e0b; flex-direction: column; align-items: flex-start; gap: 0.5rem; padding: 1.25rem;">
                        <div style="width: 100%; display: flex; justify-content: space-between; align-items: flex-start;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: hsla(38, 92%, 50%, 0.1); color: #f59e0b; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="package" size="22"></i>
                            </div>
                        </div>
                        <div style="width: 100%; text-align: <?php echo $current_lang == 'ar' ? 'right' : 'left'; ?>; margin-top: 0.5rem;">
                            <div style="font-size: 0.85rem; color: #64748b; font-weight: 600;"><?php echo __('total_products'); ?></div>
                            <div style="font-size: 1.5rem; font-weight: 900; color: #1e293b; margin-top: 0.25rem;"><?php echo $total_products; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Quick Alerts/Actions Row -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                    <?php
                    $pending_orders_count = $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending', 'processing')")->fetchColumn();
                    $low_stock_count = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= 5")->fetchColumn();
                    ?>
                    <!-- Pending Orders Alert -->
                    <div style="background: hsla(217, 91%, 60%, 0.1); border: 1px solid hsla(217, 91%, 60%, 0.2); border-radius: 16px; padding: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background: hsla(217, 91%, 60%, 0.2); color: #3b82f6; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="clock" size="24"></i>
                            </div>
                            <div>
                                <h4 style="font-weight: 800; font-size: 1rem; color: #1e3a8a;"><?php echo $pending_orders_count; ?> <?php echo __('pending_processing'); ?></h4>
                                <p style="font-size: 0.85rem; color: #64748b;"><?php echo __('needs_processing'); ?></p>
                            </div>
                        </div>
                        <a href="orders.php?status=pending" class="btn btn-outline" style="background: white; border-radius: 8px; font-size: 0.8rem; padding: 0.5rem 1rem;"><?php echo __('view_orders'); ?></a>
                    </div>

                    <!-- Low Stock Alert -->
                    <div style="background: hsla(38, 92%, 50%, 0.1); border: 1px solid hsla(38, 92%, 50%, 0.2); border-radius: 16px; padding: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background: hsla(38, 92%, 50%, 0.2); color: #f59e0b; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="alert-triangle" size="24"></i>
                            </div>
                            <div>
                                <h4 style="font-weight: 800; font-size: 1rem; color: #92400e;"><?php echo $low_stock_count; ?> <?php echo __('low_stock_items'); ?></h4>
                                <p style="font-size: 0.85rem; color: #64748b;"><?php echo __('stock_warning'); ?></p>
                            </div>
                        </div>
                        <a href="products.php" class="btn btn-outline" style="background: white; border-radius: 8px; font-size: 0.8rem; padding: 0.5rem 1rem;"><?php echo __('view_products'); ?></a>
                    </div>
                </div>

                <!-- Main Charts Area -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                    <!-- Sales Analysis (Line Chart) -->
                    <div class="table-card" style="padding: 2rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                            <h3 style="font-weight: 800; font-size: 1.25rem;"><?php echo __('sales_analysis'); ?></h3>
                            <div class="flex gap-2">
                                <button onclick="toggleSalesChart('weekly')" id="btn-weekly" class="btn btn-ghost btn-sm active-chart-btn"><?php echo __('weekly'); ?></button>
                                <button onclick="toggleSalesChart('monthly')" id="btn-monthly" class="btn btn-ghost btn-sm"><?php echo __('monthly'); ?></button>
                            </div>
                        </div>
                        <div style="position: relative; height: 320px; width: 100%;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>

                    <!-- Category Pie -->
                    <div class="table-card" style="padding: 2rem;">
                        <h3 style="font-weight: 800; font-size: 1.25rem; margin-bottom: 2rem;"><?php echo __('category_distribution'); ?></h3>
                        <div style="position: relative; height: 220px; width: 100%;">
                            <canvas id="categoryChart"></canvas>
                        </div>
                        <div style="margin-top: 1.5rem; display: grid; grid-template-columns: 1fr; gap: 0.5rem;">
                            <?php 
                            $colors = ['#3b82f6', '#f59e0b', '#10b981', '#8b5cf6', '#ef4444'];
                            $idx = 0;
                            foreach($category_data as $cat => $count): 
                            ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
                                    <span style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span style="width: 8px; height: 8px; border-radius: 50%; background: <?php echo $colors[$idx % count($colors)]; ?>;"></span>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </span>
                                    <span style="font-weight: 700;"><?php echo $count; ?></span>
                                </div>
                            <?php $idx++; endforeach; ?>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                    <!-- Top Products (Bar Chart) -->
                    <div class="table-card" style="padding: 2rem;">
                        <h3 style="font-weight: 800; font-size: 1.25rem; margin-bottom: 2rem;"><?php echo __('top_selling_products'); ?></h3>
                        <div style="position: relative; height: 300px; width: 100%;">
                            <canvas id="topProductsChart"></canvas>
                        </div>
                    </div>

                    <!-- Order Status (Pie/Doughnut) -->
                    <div class="table-card" style="padding: 2rem;">
                        <h3 style="font-weight: 800; font-size: 1.25rem; margin-bottom: 2rem;"><?php echo __('order_statuses'); ?></h3>
                        <div style="position: relative; height: 250px; width: 100%;">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem;">
                     <!-- Recent Orders Expanded -->
                     <div class="table-card">
                        <div class="table-header">
                            <h3 style="font-weight: 800;"><?php echo __('recent_incoming_orders'); ?></h3>
                            <a href="orders.php" class="btn btn-ghost btn-sm"><?php echo __('view_history'); ?> <i data-lucide="<?php echo $current_lang == 'ar' ? 'chevron-left' : 'chevron-right'; ?>"></i></a>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th><?php echo __('order_id'); ?></th>
                                    <th><?php echo __('customer_name'); ?></th>
                                    <th><?php echo __('total_amount'); ?></th>
                                    <th><?php echo __('order_date'); ?></th>
                                    <th><?php echo __('status'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($recent_orders)): ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 3rem;"><?php echo __('no_orders_yet'); ?></td></tr>
                                <?php else: ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><span style="font-weight: 800; font-family: monospace;">#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></span></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                                <div style="width: 32px; height: 32px; border-radius: 50%; background: hsl(var(--muted)); display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 800;">
                                                    <?php echo strtoupper(substr($order['full_name'], 0, 1)); ?>
                                                </div>
                                                <?php echo htmlspecialchars($order['full_name']); ?>
                                            </div>
                                        </td>
                                        <td><span style="font-weight: 800; color: hsl(var(--primary));"><?php echo formatPrice($order['total_amount']); ?></span></td>
                                        <td style="color: hsl(var(--muted-foreground));"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <?php 
                                            $statusText = __($order['status']);
                                            $statusClass = 'status-' . $order['status'];
                                            ?>
                                            <span class="badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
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
    
    <style>
        .active-chart-btn { background: hsla(var(--primary), 0.1) !important; color: hsl(var(--primary)) !important; font-weight: 700 !important; }
    </style>

    <script>
    // بيانات المبيعات
    const weeklySalesData = {
        labels: <?php echo json_encode(array_map(function($d) { return date('D', strtotime($d)); }, array_keys($last_7_days))); ?>,
        values: <?php echo json_encode(array_values($last_7_days)); ?>
    };
    const monthlySalesData = {
        labels: <?php echo json_encode(array_keys($monthly_sales_data)); ?>,
        values: <?php echo json_encode(array_values($monthly_sales_data)); ?>
    };

    let salesChart;
    function initSalesChart(data) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
        gradient.addColorStop(1, 'transparent');

        if (salesChart) salesChart.destroy();
        
        salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: '<?php echo __('sales'); ?>',
                    data: data.values,
                    borderColor: '#3b82f6',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5], color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    function toggleSalesChart(type) {
        document.getElementById('btn-weekly').classList.remove('active-chart-btn');
        document.getElementById('btn-monthly').classList.remove('active-chart-btn');
        
        if (type === 'weekly') {
            initSalesChart(weeklySalesData);
            document.getElementById('btn-weekly').classList.add('active-chart-btn');
        } else {
            initSalesChart(monthlySalesData);
            document.getElementById('btn-monthly').classList.add('active-chart-btn');
        }
    }

    // مخطط الفئات
    function initCategoryChart() {
        const ctx = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($category_data)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($category_data)); ?>,
                    backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#8b5cf6', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#fff',
                    cutout: '75%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    }

    // مخطط المنتجات الأكثر مبيعاً
    function initTopProductsChart() {
        const ctx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($top_products)); ?>,
                datasets: [{
                    label: '<?php echo __('sold_quantity'); ?>',
                    data: <?php echo json_encode(array_values($top_products)); ?>,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderRadius: 6,
                    barThickness: 30
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { display: false } },
                    y: { grid: { display: false } }
                }
            }
        });
    }

    // مخطط حالة الطلبات
    function initStatusChart() {
        const ctx = document.getElementById('statusChart').getContext('2d');
        const statusColors = {
            'pending': '#f59e0b',
            'processing': '#3b82f6',
            'shipped': '#8b5cf6',
            'delivered': '#10b981',
            'cancelled': '#ef4444'
        };
        const labels = <?php echo json_encode(array_keys($order_status_data)); ?>;
        const bgColors = labels.map(label => statusColors[label] || '#cbd5e1');

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels.map(l => {
                    switch(l) {
                        case 'pending': return '<?php echo __('pending'); ?>';
                        case 'processing': return '<?php echo __('processing'); ?>';
                        case 'shipped': return '<?php echo __('shipped'); ?>';
                        case 'delivered': return '<?php echo __('delivered'); ?>';
                        case 'cancelled': return '<?php echo __('cancelled'); ?>';
                        default: return l;
                    }
                }),
                datasets: [{
                    data: <?php echo json_encode(array_values($order_status_data)); ?>,
                    backgroundColor: bgColors,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 15, font: { size: 10 } }
                    } 
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initSalesChart(weeklySalesData);
        initCategoryChart();
        initTopProductsChart();
        initStatusChart();
    });
    </script>
</body>
</html>
