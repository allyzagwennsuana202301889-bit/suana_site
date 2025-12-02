<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create and Read Categories</title>
    <link rel="stylesheet" href="category.css">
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
        <a href="add_order.php">Order <table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav> 

<section class ="catgy">
<?php
include 'database.php';

if (isset($_POST['save'])) {
    $name = $_POST['category_name'];
    $conn->query("INSERT INTO category (category_name) VALUES ('$name')");
    header("Refresh:0");
}
?>

<form method="POST">
    <label>Category Name:</label>
    <input type="text" name="category_name" required>
    <button type="submit" name="save">Save</button>
</form>
</section>

<section class="ca">
      <?php
      include 'database.php';

      $sql = "SELECT * FROM category";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        echo "<table class='tb'>";
        while ($row = $result->fetch_assoc()) {
             echo "
            <tr>
            <td>{$row['category_name']}</td>
            <td>  <a href='edit_category.php?category_id=".$row['category_id']."'>Edit</a></td>
            <td><a href='delete_category.php?category_id=".$row['category_id']."'>Delete</a></td>
            </tr>
        ";
    }

    echo "</table>";
} 
       
      ?>
</section>
</body>
</html>







