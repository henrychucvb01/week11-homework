<?php
include 'db_connect.php';

$sql = "SELECT * FROM products_tbl";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Products</h1>

<nav>
    <a href="list_users.php">Users</a> |
    <a href="list_products.php">Products</a> |
    <a href="list_orders.php">Orders</a>
</nav>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Item Type</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['product_id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['item_type']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>