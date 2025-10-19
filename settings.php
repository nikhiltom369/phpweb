<?php
session_start();
require("includes/common.php");

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Settings | Life Style Store</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <script src="js/jquery.js"></script>
        <script src="js/bootstrap.min.js"></script>
    </head>
    <body>
        <?php include 'includes/header.php'; ?>
        <div class="container-fluid" id="content">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <img src="img/settings.jpg" class="img-responsive" alt="Settings Image">
                </div>
                <div class="col-lg-4 col-md-6" id="settings-container">
                    <h4>Change Password</h4>
                    <?php
                    if(isset($_GET['error'])) {
                        echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
                    }
                    if(isset($_GET['success'])) {
                        echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
                    }
                    ?>
                    <form action="settings_script.php" method="POST">
                        <div class="form-group">
                            <input type="password" class="form-control" name="old-password" placeholder="Old Password" required>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password" placeholder="New Password" required>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password1" placeholder="Re-type New Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Change</button>
                    </form>
                </div>
            </div>
        </div>
        <?php include("includes/footer.php"); ?>
    </body>
</html>