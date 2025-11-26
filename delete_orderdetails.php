<?php
include 'database.php';

if (!isset($_GET['orders_id'])) die("No Order Details ID");

$orders_id = $_GET['orders_id'];
$conn->query("DELETE FROM orders WHERE orders_id=$orders_id");

header("Location: index.php"); // go back to main page

?>