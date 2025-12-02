<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create and Read Customer Data</title>
     <link rel="stylesheet" href="customer.css">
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
        <a href="add_order.php">Order<table></table></a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav>

<section class= "additional">
<?php
include 'database.php'; // Connect to database
?>

<label>Add New Customer</label>
<form method="POST">
    Name: <input type="text" name="Cname" required>
    Phone: <input type="text" name="phone_num" required>
    Email: <input type="email" name="email" required>
    
    <button type="submit" name="add_customer">Add</button>
</form>

<?php
if (isset($_POST['add_customer'])) {
    $Cname = $_POST['Cname'];
    $email = $_POST['email'];
    $phone_num = $_POST['phone_num'];

    $sql = "INSERT INTO customers (Cname, phone_num, email) VALUES ('$Cname', '$phone_num', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "New customer added!";
        header("Refresh:0"); // refresh to show new data
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</section>

<section class="customers">

<?php
include 'database.php';

$sql = "SELECT * FROM customers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    echo "<table class='credentials'>";

    while ($row = $result->fetch_assoc()) {

        echo "
            <tr>
                <td>{$row['Cname']}</td>
                <td>{$row['phone_num']}</td>
                <td>{$row['email']}</td>
                <td><a href='edit_customer.php?customer_id={$row['customer_id']}'>Edit</a></td>
                <td><a href='delete_customer.php?customer_id={$row['customer_id']}'>Delete</a></td>
            </tr>
        ";
    }

    echo "</table>";

} 
?>
</section>



</body>
</html>



