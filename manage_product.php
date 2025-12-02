<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create and Read Products</title>
    <link rel="stylesheet" href="manage_product.css">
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
        <a href="add_order.php">Order<table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav> 


<section class = "prodcat">
<?php
include 'database.php';

$category = $conn->query("SELECT * FROM category");

if (isset($_POST['save'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $conn->query("INSERT INTO products(name, price, category_id)
                  VALUES ('$name', '$price', '$category_id')");

    header("Location: manage_product.php");
}
?>

<form method="POST">
    
    <label>Product Name:</label>
    <input type="text" name="name" required>
    

    <label>Price:</label>
    <input type="number" step="0.01" name="price" required>

    <label>Category:</label>
    <select name="category_id">
        <?php while ($cat = $category->fetch_assoc()) { ?>
            <option value="<?= $cat['category_id'] ?>">
                <?= $cat['category_name'] ?>
            </option>
        <?php } ?>

    </select>
<button type="submit" name="save" class ="sv">Save</button>
</form>
</section>


<section class = "prod">
<?php
include 'database.php';

$sql = "
    SELECT p.*, c.category_name
    FROM products p
    JOIN category c ON p.category_id = c.category_id
";

$result = $conn->query($sql);
?>
<table class = "cgry">

    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Category</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['price'] ?></td>
        <td><?= $row['category_name'] ?></td>
        <td>
            <a href="edit_product.php?product_id=<?= $row['product_id'] ?>">Edit</a>
            <a href="delete_products.php?id=<?= $row['product_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
    </section>
</body>
</html>        