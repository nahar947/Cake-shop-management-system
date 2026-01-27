<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $product  = mysqli_real_escape_string($conn, $_POST['product_name']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    mysqli_query($conn, "INSERT INTO orders (customer_name, product_name, phone, address)
                        VALUES ('$customer', '$product', '$phone', '$address')");

    header("Location: menu.php?success=1");
    exit();
}
?>
