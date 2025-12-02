<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer Data</title>
     <link rel="stylesheet" href="Edit_customer.css">
</head>

<body>
      <div class="container">
    <nav class="nav">
      <div class="nav-logo">
        <h1>The Ins</h1>
         <img src="clean logo1.png">
      </div>
      <div class="nav-links">
        <a href="browse.html">Browse</a>
        <a href="manage_categories.php">Category</a>
        <a href="manage_product.php">Products</a>
        <a href="add_order.php">Order List<table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav>

<section class = "editC">
<?php
include 'database.php';

if (!isset($_GET['customer_id'])) die("No customer ID");

$customer_id = $_GET['customer_id'];
$result = $conn->query("SELECT * FROM customers WHERE customer_id=$customer_id");
$row = $result->fetch_assoc();

if (!$row) die("Customer not found");

if (isset($_POST['update'])) {
    $Cname = $_POST['Cname'];
    $email = $_POST['email'];
    $phone_num = $_POST['phone_num'];

    $conn->query("UPDATE customers SET Cname='$Cname', email='$email', phone_num='$phone_num' WHERE customer_id=$customer_id");
    echo "Customer updated!";
    header("Refresh:0; url=add_customer.php"); // redirect back to main page
}
?>

<form method="POST" class="inserted">
    Name: <input type="text" name="Cname" value="<?php echo $row['Cname']; ?>">
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>">
    Phone: <input type="text" name="phone_num" value="<?php echo $row['phone_num']; ?>">
    <button type="submit" name="update" class="update-btn">Update</button>
    <a href="add_customer.php" class="cancel-btn">Cancel</a>
</form>

</section>
</div>
</body>
</html>
