<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM orders WHERE id=$id");
header("Location: admin.php");
exit();
?>
