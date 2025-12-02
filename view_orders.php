<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order List</title>
    <link rel="stylesheet" href="vieworder.css">
</head>
<body>
         <div class="container">
    <nav class="nav">
      <div class="nav-logo">
        <h1>The Ins</h1>
        <img src ="clean logo1.png">
      </div>
      <div class="nav-links">
        <a href="add_customer.php">Register</a>
        <a href="manage_categories.php">Category</a>
        <a href="manage_product.php">Products</a>
        <a href="browse.html">Browse<table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav> 

<section class ="vew">
<?php
include 'database.php';

// 1️⃣ Get order ID from URL
if (!isset($_GET['orders_id'])) {
    die("No order ID provided.");
}
$orders_id = (int)$_GET['orders_id'];

// 2️⃣ Get order info (customer + date) using LEFT JOIN
$order_sql = "
    SELECT o.*, c.Cname AS customer_name
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.orders_id = $orders_id
";
$order_result = $conn->query($order_sql);
$order = $order_result->fetch_assoc();

if (!$order) {
    die("Order not found for ID: $orders_id");
}

// 3️⃣ Get order items with product names
$item_sql = "
    SELECT oi.*, p.name AS product_name
    FROM order_item oi
    LEFT JOIN products p ON oi.product_id = p.product_id
    WHERE oi.orders_id = $orders_id
";
$items = $conn->query($item_sql);
?>
<div class = "info">
<h1>Order #<?= $orders_id ?></h1>

<p><strong>Customer:</strong> <?= $order['customer_name'] ?? 'Unknown' ?></p>
<p><strong>Date:</strong> <?= $order['orders_date'] ?? 'Unknown' ?></p>
<p><strong>Address:</strong> <?= $order['address'] ?? 'N/A' ?></p>
<p><strong>Payment Method:</strong> <?= $order['payment_method'] ?? 'N/A' ?></p>
<p><strong>Status:</strong> <?= $order['status'] ?? 'N/A' ?></p>
</div>
</section>

<section class ="result">
<table class ="display">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
    </tr>

    <?php 
    $grand_total = 0;
    while ($item = $items->fetch_assoc()) { 
        $total = $item['Iquantity'] * $item['Iprice'];
        $grand_total += $total;
    ?>
    <tr>
        <td><?= $item['product_name'] ?? 'Unknown' ?></td>
        <td><?= $item['Iquantity'] ?? 0 ?></td>
        <td><?= number_format($item['Iprice'], 2) ?></td>
        <td><?= number_format($total, 2) ?></td>
    </tr>
    <?php } ?>
    <tr class ="totes">
        <th colspan="3">Grand Total</th>
        <th><?= number_format($grand_total, 2) ?></th>
    </tr>

</table>
</section>
<div class ="bor">
<a href="orders_list.php">Back to Orders</a>
    </div>
</body>
</html>