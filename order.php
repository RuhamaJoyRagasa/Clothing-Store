<?php
$firebaseURL = "https://clothing-store-d3594-default-rtdb.firebaseio.com/orders.json";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['orderData'])) {
    
    $products = json_decode($_POST['orderData'], true);
    if (!$products || !is_array($products)) {
        die("<p>Invalid order data. <a href='index.php'>Go back</a></p>");
    }
    
    $totalAmount = 0;
    $orderItems = [];
    
    foreach ($products as $item) {
        $lineTotal = ($item['price'] + $item['sizeAddon']) * $item['qty'];
        $totalAmount += $lineTotal;
        $orderItems[] = [
            'name' => htmlspecialchars($item['name']),
            'price' => $item['price'],
            'sizeAddon' => $item['sizeAddon'],
            'quantity' => $item['qty'],
            'lineTotal' => $lineTotal
        ];
    }
    
    $orderId = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
    
    $orderData = [
        'orderId' => $orderId,
        'items' => $orderItems,
        'grandTotal' => $totalAmount,
        'created_at' => date("Y-m-d H:i:s"),
        'status' => 'pending'
    ];
    
    $options = [
        "http" => [
            "header" => "Content-Type: application/json",
            "method" => "POST",
            "content" => json_encode($orderData),
            "timeout" => 10,
            "ignore_errors" => true
        ]
    ];
    
    $context = stream_context_create($options);
    $result = @file_get_contents($firebaseURL, false, $context);
    
    $httpCode = 0;
    if (isset($http_response_header[0])) {
        preg_match('/HTTP\/\d\.\d\s+(\d+)/', $http_response_header[0], $matches);
        $httpCode = intval($matches[1] ?? 0);
    }
    
    $firebaseSuccess = ($result !== false && ($httpCode === 200 || $httpCode === 201));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receipt <?= $orderId ?></title>
<style>
body { font-family: "Poppins", sans-serif; margin: 40px; background: #f8f9fa; }
.receipt { background: #fff; width: 100%; max-width: 500px; padding: 40px; margin: auto; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);}
h1 { text-align: center; font-family: 'Playfair Display', serif; margin-bottom: 10px;}
.order-id { text-align: center; color: #666; margin-bottom: 30px; font-size: 14px;}
.line { display: flex; justify-content: space-between; margin: 10px 0; border-bottom: 1px dashed #eee; padding-bottom: 5px;}
.total-box { display: flex; justify-content: space-between; font-weight: bold; margin-top: 20px; padding-top: 15px; border-top: 2px solid #333;}
.btn { display: block; width: 100%; text-align: center; background: #2d3436; color: #fff; padding: 12px; text-decoration: none; margin-top: 20px; border-radius: 4px;}
.status { text-align: center; padding: 10px; margin-top: 15px; border-radius: 4px; font-size: 13px; }
.status.success { background: #d4edda; color: #155724; }
.status.error { background: #f8d7da; color: #721c24; }
</style>
</head>
<body>

<div class="receipt">
    <h1>Receipt</h1>
    <p class="order-id"><?= $orderId ?><br><?= date("M d, Y h:i A") ?></p>
    
    <?php foreach ($orderItems as $item): ?>
    <div class="line">
        <span><?= $item['name'] ?> (x<?= $item['quantity'] ?>)</span>
        <span>₱<?= number_format($item['lineTotal'],2) ?></span>
    </div>
    <?php endforeach; ?>
    
    <div class="total-box">
        <span>GRAND TOTAL</span>
        <span>₱<?= number_format($totalAmount,2) ?></span>
    </div>
    
    <div class="status <?= $firebaseSuccess ? 'success' : 'error' ?>">
        <?= $firebaseSuccess ? '✓ Order confirmed & synced to Firebase' : '⚠ Order saved. Firebase sync failed.' ?>
    </div>
    
    <a href="index.php" class="btn">Back to Store</a>
</div>

</body>
</html>

<?php
} else {
    echo "<p>No order found. <a href='index.php'>Go back</a></p>";
}
?>
    

