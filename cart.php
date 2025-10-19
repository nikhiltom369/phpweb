<?php
session_start();
require("common.php");

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit();
}

// Get user_id from session
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart | Life Style Store</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</head>
<body>
    <div class="container-fluid" id="content">
        <?php include 'header.php'; ?>
        
        <div class="row decor_bg">
            <div class="col-md-6">
                <table class="table table-striped">
                    <?php
                    // Fetch cart items with prepared statement
                    $query = "SELECT i.id, i.name, i.price 
                             FROM user_item ui 
                             JOIN items i ON ui.item_id = i.id 
                             WHERE ui.user_id = ? AND ui.status = 1";
                    
                    $stmt = mysqli_prepare($con, $query);
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    
                    if (mysqli_num_rows($result) >= 1) {
                    ?>
                        <thead>
                            <tr>
                                <th>Item Number</th>
                                <th>Item Name</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sum = 0;
                            $id_array = array();
                            
                            while ($row = mysqli_fetch_assoc($result)) {
                                $sum += $row["price"];
                                $id_array[] = $row["id"];
                            ?>
                                <tr>
                                    <td>#<?php echo $row["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                    <td>Rs <?php echo $row["price"]; ?></td>
                                    <td>
                                        <a href='cart-remove.php?id=<?php echo $row["id"]; ?>' 
                                           class='btn btn-danger btn-sm'>Remove</a>
                                    </td>
                                </tr>
                            <?php
                            }
                            $id_string = implode(',', $id_array);
                            ?>
                            <tr>
                                <td></td>
                                <td><strong>Total</strong></td>
                                <td>Rs <?php echo $sum; ?></td>
                                <td>
                                    <a href='order.php' class='btn btn-primary'>Confirm Order</a>
                                </td>
                            </tr>
                        </tbody>
                    <?php
                    } else {
                    ?>
                        <div class="alert alert-info">
                            Your Cart is Empty. <a href="products.php">Click here</a> to add items!
                        </div>
                    <?php
                    }
                    ?>
                </table>
            </div>
            <div class="col-lg-4 col-md-6">
                <img src="img/confirmorder.png" class="img-responsive" alt="Confirm Order">
            </div>
        </div>
    </div>
    <?php include("includes/footer.php"); ?>
</body>
</html>