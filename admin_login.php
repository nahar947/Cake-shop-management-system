<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";

if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['id'];
            header("Location: admin.php");
            exit();
        } else {
            $error = "Invalid login";
        }
    } else {
        $error = "Invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
<h2>Admin Login</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" class="form-control mb-2" required>
<input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
<button type="submit" class="btn btn-primary">Login</button>
</form>
</div>
</body>
</html>
