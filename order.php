<?php
require("includes/common.php");

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Update cart items status to 'Confirmed' (status = 2)
$update_query = "UPDATE user_item SET status = 2 WHERE user_id = ? AND status = 1";
$stmt = mysqli_prepare($con, $update_query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Order Confirmation | Life Style Store</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <script src="js/jquery.js"></script>
        <script src="js/bootstrap.min.js"></script>
    </head>
    <body>
        <?php include 'includes/header.php'; ?>
        <div class="container-fluid" id="content">
            <div class="col-md-12">
                <div class="jumbotron">
                    <h3 class="text-center">Your order has been placed successfully. Thank you for shopping with us.</h3>
                    <hr>
                    <p class="text-center">Your order will be delivered within 2-3 business days.</p>
                    <hr>
                    <p class="text-center">
                        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                        <a href="cart.php" class="btn btn-info">View Cart</a>
                    </p>
                </div>
            </div>
        </div>
        <?php include("includes/footer.php"); ?>
    </body>
</html>