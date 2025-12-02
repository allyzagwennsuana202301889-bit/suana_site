<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="edit_product.css">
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
        <a href="browse.html">Browse</a>
        <a href="add_order.php">Order List<table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav> 



<section class = "ecatg">
<?php
include 'database.php';

// 1. Must have product_id
if (!isset($_GET['product_id'])) die("No product ID");
$product_id = (int)$_GET['product_id'];

// 2. Get the product
$product_result = $conn->query("SELECT * FROM products WHERE product_id=$product_id");
$product = $product_result->fetch_assoc();

// 3. Get categories for dropdown
$categories = $conn->query("SELECT * FROM category");

// 4. Handle update
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $sql = "UPDATE products 
            SET name='$name', price='$price', category_id='$category_id'
            WHERE product_id=$product_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_product.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<form method="POST" class ="icatg">

<label>Product Name:</label>
<input type="text" name="name" value="<?= $product['name'] ?>">

<label>Price:</label>
<input type="number" step="0.01" name="price" value="<?= $product['price'] ?>">

<label>Category:</label>
<select name="category_id">
    <?php while ($cat = $categories->fetch_assoc()) { ?>
        <option value="<?= $cat["category_id"] ?>"
            <?= ($cat["category_id"] == $product["category_id"]) ? 'selected' : '' ?>>
            <?= $cat["category_name"] ?>
        </option>
    <?php } ?>
</select>

<button name="update" class = "update">Update</button>
<a href = "manage_product.php" class ="back"> Back </a>

</form>
    </section>