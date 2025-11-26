
<?php
include 'database.php';

if (!isset($_GET['customer_id'])) die("No customer ID");

$customer_id = $_GET['customer_id'];
$conn->query("DELETE FROM customers WHERE customer_id=$customer_id");

header("Location: add_customer.php"); // go back to main page

?>



