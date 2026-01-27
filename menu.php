<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Menu</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="product_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Our Menu</h2>
            <?php if (isset($_GET['success'])) { ?>
                <div class="alert alert-success">Order placed successfully!</div>
            <?php } ?>
        </div>

        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-sm-6 col-lg-4">
                <div class="box">
                    <div class="img-box">
                        <img src="images/<?php echo $row['image']; ?>" alt="">
                    </div>
                    <div class="detail-box">
                        <h5><?php echo $row['name']; ?></h5>
                        <h6>৳<?php echo $row['price']; ?></h6>

                        <form method="POST" action="order.php">
                            <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                            <input type="text" name="customer_name" placeholder="Your Name" required class="form-control mb-2">
                            <input type="text" name="phone" placeholder="Phone Number" required class="form-control mb-2">
                            <textarea name="address" placeholder="Address" required class="form-control mb-2"></textarea>
                            <button type="submit" class="btn btn-primary">Order Now</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/bootstrap.js"></script>
</body>
</html>
