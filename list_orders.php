<?php
include 'db_connect.php';

$sql = "
SELECT 
    users_tbl.first_name,
    users_tbl.last_name,
    users_tbl.email,
    products_tbl.product_name,
    orders_tbl.order_status
FROM orders_tbl

INNER JOIN users_tbl
ON orders_tbl.customer_id = users_tbl.user_id

INNER JOIN products_tbl
ON orders_tbl.product_id = products_tbl.product_id

LIMIT 10
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>

<h1>Orders</h1>

<nav>
    <a href="list_users.php">Users</a> |
    <a href="list_products.php">Products</a> |
    <a href="list_orders.php">Orders</a>
</nav>

<br>

<table border="1" cellpadding="8">

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Product</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td>
        <?php echo $row['first_name'] . " " . $row['last_name']; ?>
    </td>

    <td>
        <?php echo $row['email']; ?>
    </td>

    <td>
        <?php echo $row['product_name']; ?>
    </td>

    <td>
        <?php echo $row['order_status']; ?>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>