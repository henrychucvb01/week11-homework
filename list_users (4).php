<?php
include 'db_connect.php';

$sql = "SELECT * FROM users_tbl";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>

<h1>Users</h1>

<nav>
    <a href="list_users.php">Users</a> |
    <a href="list_products.php">Products</a> |
    <a href="list_orders.php">Orders</a>
</nav>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo $row['first_name']; ?></td>
    <td><?php echo $row['last_name']; ?></td>
    <td><?php echo $row['email']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>