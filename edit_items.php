<?php
include 'database.php';

if (!isset($_GET['item_id'])) die("No item ID");

$item_id = $_GET['item_id'];
$result = $conn->query("SELECT * FROM order_item WHERE item_id=$item_id");
$row = $result->fetch_assoc();

if (!$row) die("Item not found");

if (isset($_POST['update'])) {
    $Iname = $_POST['name'];
    $Iquantity = $_POST['quantity'];
    $Iprice = $_POST['price'];

    $conn->query("
        UPDATE order_item 
        SET Iname='$Iname', Iquantity='$Iquantity', Iprice='$Iprice' 
        WHERE item_id=$item_id
    ");

    echo "Item updated!";
    header("Refresh:0; url=index.php");
}
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['Iname']; ?>">
    Quantity: <input type="number" name="quantity" value="<?php echo $row['Iquantity']; ?>">
    Price: <input type="number" name="price" value="<?php echo $row['Iprice']; ?>">
    <button type="submit" name="update">Update</button>
</form>
