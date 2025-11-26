<?php
include 'database.php';

// Get order ID
if (!isset($_GET['orders_id'])) {
    die("Order ID missing.");
}

$orders_id = (int)$_GET['orders_id'];

// Fetch order info
$order = $conn->query("
    SELECT * FROM orders WHERE orders_id = $orders_id
")->fetch_assoc();

if (!$order) die("Order not found.");

// Fetch customers
$customers = $conn->query("SELECT * FROM customers");

// Fetch products
$products = $conn->query("SELECT * FROM products");

// Fetch existing order items
$order_items = [];
$result = $conn->query("SELECT * FROM order_item WHERE orders_id = $orders_id");
while ($row = $result->fetch_assoc()) {
    $order_items[$row['product_id']] = $row['iquantity'];
}

// -----------------------------
// UPDATE METHOD
// -----------------------------
if (isset($_POST['update_order'])) {

    $customer_id = $_POST['customer_id'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];
    $status = $_POST['status'];

    // Update main order table
    $conn->query("
        UPDATE orders
        SET customer_id = $customer_id,
            address = '$address',
            payment_method = '$payment_method',
            status = '$status'
        WHERE orders_id = $orders_id
    ");

    // Update order items
    foreach ($_POST['quantity'] as $product_id => $qty) {

        // Remove items with 0 quantity
        if ($qty == 0) {
            $conn->query("
                DELETE FROM order_item 
                WHERE orders_id = $orders_id AND product_id = $product_id
            ");
            continue;
        }

        // Check if item already exists
        $check = $conn->query("
            SELECT * FROM order_item
            WHERE orders_id = $orders_id AND product_id = $product_id
        ");

        if ($check->num_rows > 0) {
            // Update quantity
            $conn->query("
                UPDATE order_item
                SET iquantity = $qty
                WHERE orders_id = $orders_id AND product_id = $product_id
            ");
        } else {
            // Insert new product
            $p = $conn->query("SELECT price FROM products WHERE product_id = $product_id")->fetch_assoc();
            $price = $p['price'];

            $conn->query("
                INSERT INTO order_item (orders_id, product_id, iquantity, iprice)
                VALUES ($orders_id, $product_id, $qty, $price)
            ");
        }
    }

    header("Location: view_orders.php?orders_id=$orders_id");
    exit;
}
?>

<h2>Edit Order #<?= $orders_id ?></h2>

<form method="POST">

    <label>Customer:</label>
    <select name="customer_id">
        <?php while ($c = $customers->fetch_assoc()) { ?>
            <option value="<?= $c['customer_id'] ?>" 
                <?= $c['customer_id'] == $order['customer_id'] ? "selected" : "" ?>>
                <?= $c['Cname'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Address:
    <input type="text" name="address" value="<?= $order['address'] ?>" required><br><br>

    Payment Method:
    <input type="text" name="payment_method" value="<?= $order['payment_method'] ?>" required><br><br>

    Status:
    <select name="status">
        <option <?= $order['status']=="Pending" ? "selected":"" ?>>Pending</option>
        <option <?= $order['status']=="Completed" ? "selected":"" ?>>Completed</option>
        <option <?= $order['status']=="Cancelled" ? "selected":"" ?>>Cancelled</option>
    </select><br><br>

    <h3>Products</h3>
    <?php 
    $products->data_seek(0); // rewind
    while ($p = $products->fetch_assoc()) { 
        $pid = $p['product_id'];
        $qty = $order_items[$pid] ?? 0;
    ?>
        <label><?= $p['name'] ?> - <?= $p['price'] ?></label>
        <input type="number" name="quantity[<?= $pid ?>]" value="<?= $qty ?>" min="0">
        <br>
    <?php } ?>

    <br>
    <button type="submit" name="update_order">Update Order</button>
    <a href="view_orders.php?orders_id=<?= $orders_id ?>">Cancel</a>

</form>
