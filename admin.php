<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include "config/db.php";
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Orders</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
<h2>All Orders <a href="logout.php" class="btn btn-secondary float-right">Logout</a></h2>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Product</th>
<th>Phone</th>
<th>Address</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer_name']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['order_date']; ?></td>
<td>
<a href="delete_order.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm" 
   onclick="return confirm('Delete this order?');">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
