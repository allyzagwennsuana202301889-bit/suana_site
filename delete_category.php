<?php
include 'database.php';

$category_id = $_GET['category_id'];
$conn->query("DELETE FROM category WHERE category_id=$category_id");
header("Location: manage_categories.php");

