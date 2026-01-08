<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

if (!isset($_GET['id'])) {
    die("ID missing");
}

$order_id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found");
}

$items = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items->execute([$order_id]);
$order_items = $items->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة طلب #<?php echo $order['id']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; padding: 2rem; background: #fff; color: #000; direction: rtl; }
        .invoice-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 1rem; margin-bottom: 2rem; }
        .logo { font-size: 2rem; font-weight: bold; color: #333; }
        .invoice-title { font-size: 1.5rem; color: #666; }
        
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
        .box { background: #f9f9f9; padding: 1.5rem; border-radius: 8px; }
        .box h3 { margin-top: 0; font-size: 1.1rem; border-bottom: 1px solid #ddd; padding-bottom: 0.5rem; margin-bottom: 1rem; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 0.5rem; }
        .label { font-weight: bold; color: #555; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { padding: 1rem; border: 1px solid #ddd; text-align: right; }
        th { background: #f0f0f0; }
        
        .total-section { text-align: left; margin-left: auto; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 0.5rem 0; font-size: 1.1rem; }
        .grand-total { font-weight: bold; font-size: 1.5rem; border-top: 2px solid #333; margin-top: 0.5rem; padding-top: 0.5rem; }
        
        .footer { text-align: center; margin-top: 4rem; color: #777; font-size: 0.9rem; border-top: 1px solid #eee; padding-top: 1rem; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            .box { border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
    
    <div class="invoice-header">
        <div class="logo">متجري</div>
        <div class="invoice-title">فاتورة ضريبية</div>
        <button onclick="window.print()" class="no-print" style="padding: 10px 20px; background: #000; color: #fff; border: none; cursor: pointer; border-radius: 5px;">طباعة الفاتورة 🖨️</button>
    </div>

    <div class="grid-2">
        <div class="box">
            <h3>معلومات الفاتورة</h3>
            <div class="info-row"><span class="label">رقم الطلب:</span> <span>#<?php echo $order['id']; ?></span></div>
            <div class="info-row"><span class="label">تاريخ الطلب:</span> <span><?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></span></div>
            <div class="info-row"><span class="label">الحالة:</span> <span><?php echo $order['status']; ?></span></div>
        </div>
        <div class="box">
            <h3>معلومات العميل</h3>
            <div class="info-row"><span class="label">الاسم:</span> <span><?php echo htmlspecialchars($order['full_name']); ?></span></div>
            <div class="info-row"><span class="label">الهاتف:</span> <span><?php echo htmlspecialchars($order['phone']); ?></span></div>
            <div class="info-row"><span class="label">العنوان:</span> <span><?php echo htmlspecialchars($order['shipping_address']); ?></span></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo formatPrice($item['price']); ?></td>
                <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>المجموع الفرعي:</span>
            <span><?php echo formatPrice($order['total_amount']); // Assuming included shipping logic elsewhere in generic view ?></span>
        </div>
        <div class="total-row">
            <span>الشحن:</span>
            <span>مجاني</span>
        </div>
        <div class="total-row grand-total">
            <span>الإجمالي النهائي:</span>
            <span><?php echo formatPrice($order['total_amount']); ?></span>
        </div>
    </div>

    <div class="footer">
        شكراً لتسوقكم معنا! <br>
        www.store.com | +966 50 000 0000
    </div>

</body>
</html>
