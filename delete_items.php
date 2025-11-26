<?php
include 'database.php';

if (!isset($_GET['item_id'])) die("No item ID");

$item_id = $_GET['item_id'];
$conn->query("DELETE FROM order_item WHERE item_id=$item_id");

header("Location: index.php"); // go back to main page
?>