<?php
session_start();
require("common.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

// Validate item id and user session
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['user_id'];
    
    // Use prepared statement to prevent SQL injection
    $query = "DELETE FROM user_item WHERE item_id = ? AND user_id = ? AND status = 1";
    $stmt = mysqli_prepare($con, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $item_id, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("location: cart.php?remove=success");
        } else {
            die("Error removing item: " . mysqli_error($con));
        }
    } else {
        die("Error preparing statement: " . mysqli_error($con));
    }
} else {
    header("location: cart.php?remove=invalid");
}
exit();
?>