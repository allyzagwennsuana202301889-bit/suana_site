<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Order</title>
     <link rel="stylesheet" href="list.css">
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


<section class = "ordlst">
    <?php
include 'database.php';

// Get all orders with customer name and total items
$sql = "
    SELECT o.orders_id, o.orders_date, c.Cname AS customer_name,
           SUM(oi.iquantity) AS total_items
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.customer_id
    LEFT JOIN order_item oi ON o.orders_id = oi.orders_id
    GROUP BY o.orders_id
    ORDER BY o.orders_date DESC
";

$result = $conn->query($sql);
?>

<h1>Orders List</h1>

<table class ="tblorl">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total Items</th>
        <th>Date</th>
        <th>View</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['orders_id'] ?></td>
        <td><?= $row['customer_name'] ?? 'Unknown' ?></td>
        <td><?= $row['total_items'] ?? 0 ?></td>
        <td><?= $row['orders_date'] ?? 'N/A' ?></td>
        <td>
            <a href="view_orders.php?orders_id=<?= $row['orders_id'] ?>">View</a>
        </td>
    </tr>
    <?php } ?>
</table>

<a href = "add_order.php" class ="ads"> Add order </a>
    </section>
</body>
</html>








