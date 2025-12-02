<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order</title>
    <link rel="stylesheet" href="addorder.css">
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

<section class = "adod">
<?php
include 'database.php';

// Fetch customers
$customers = $conn->query("SELECT * FROM customers");

// Fetch products
$products = $conn->query("SELECT * FROM products");

if (isset($_POST['place_order'])) {
    $customer_id = (int)$_POST['customer_id'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];
    $status = $_POST['status'];

    // Insert into orders table
    $conn->query("
        INSERT INTO orders (customer_id, address, payment_method, status, orders_date)
        VALUES ($customer_id, '$address', '$payment_method', '$status', NOW())
    ");

    // Get generated order ID
    $orders_id = $conn->insert_id;

    // Loop through products
    foreach ($_POST['quantity'] as $product_id => $qty) {
        if ($qty > 0) {
            $p = $conn->query("SELECT price FROM products WHERE product_id = $product_id")->fetch_assoc();
            $price = $p['price'];

            $conn->query("
                INSERT INTO order_item (orders_id, product_id, iquantity, iprice)
                VALUES ($orders_id, $product_id, $qty, $price)
            ");
        }
    }

    // Redirect to view order page
    header("Location: orders_list.php?");
    exit;
}
?>

<h2>Add New Order</h2>

<form method="POST" >

    <label>Customer:</label>
    <select name="customer_id" required>
        <?php while ($c = $customers->fetch_assoc()) { ?>
            <option value="<?= $c['customer_id'] ?>"><?= $c['Cname'] ?></option>
        <?php } ?>
    </select>
    <br><br>

    <label>Address:</label>
    <input type="text" name="address" required><br><br>

    <label>Payment Method:</label>
    <input type="text" name="payment_method" required><br><br>

    <label>Status:</label>
    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select>
    <br><br>
    </section>

    <section class ="prord">
    <h3>Products:</h3>
    <?php
    // Reload products pointer
    $products = $conn->query("SELECT * FROM products");
    while ($p = $products->fetch_assoc()) { ?>
        <label><?= $p['name'] ?> (₱<?= $p['price'] ?>)</label>
        <input type="number" name="quantity[<?= $p['product_id'] ?>]" min="0" value="0">
        <br>
    <?php } ?>

    <div class = "btns">
    <button type="submit" name="place_order">Place Order</button>
    <a href="orders_list.php">Orders List</a>
    </div>
</form>
    </section>
</body>
</html>