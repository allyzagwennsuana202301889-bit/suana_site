<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link rel="stylesheet" href="editaddC.css">
</head>
<body>
         <div class="container">
    <nav class="nav">
      <div class="nav-logo">
        <h1>The Ins</h1>
         <img src="clean logo1.png">
      </div>
      <div class="nav-links">
        <a href="add_customer.php">Register</a>
        <a href="browse.html">Browse</a>
        <a href="manage_product.php">Products</a>
        <a href="add_order.php">Order List<table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav> 




<section class = "editCA">
<?php
include 'database.php';

// 1. Must have category_id
if (!isset($_GET['category_id'])) die("No category ID");

$category_id = (int)$_GET['category_id'];

// 2. Get category info
$result = $conn->query("SELECT * FROM category WHERE category_id=$category_id");
$category = $result->fetch_assoc();
if (!$category) die("Category not found");

// 3. Handle update
if (isset($_POST['update'])) {
    $category_name = $_POST['name']; // matches input name

    $sql = "UPDATE category SET category_name='$category_name' WHERE category_id=$category_id";
    if ($conn->query($sql) === TRUE) {
        echo "Category updated!";
        header("Refresh:0; url=manage_categories.php"); // redirect back
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h1>Edit Category</h1>
<form method="POST" class = "inputCA">
    <label></label>
    <input type="text" name="name" value="<?= htmlspecialchars($category['category_name']) ?>" required>
    <button type="submit" name="update" class="update">Update</button>
    <a href="manage_categories.php" class="back">Cancel</a>
</form>
</section>
</body>
</html>

