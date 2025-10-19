<?php
// Start the session if not already started
session_start();

// Include database connection
require("common.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php?error=login');
    exit();
}

// Check if item_id is provided and valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['user_id'];
    
    // Check if item already exists in cart
    $check_query = "SELECT * FROM user_item WHERE user_id = ? AND item_id = ? AND status = 1";
    $check_stmt = mysqli_prepare($con, $check_query);
    mysqli_stmt_bind_param($check_stmt, "ii", $user_id, $item_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($result) > 0) {
        header('location: products.php?error=already_in_cart');
        exit();
    }
    
    // Add item to cart using prepared statement
    $query = "INSERT INTO user_item(user_id, item_id, status) VALUES (?, ?, 1)";
    $stmt = mysqli_prepare($con, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $item_id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('location: products.php?success=added');
            exit();
        } else {
            die("Error adding item to cart: " . mysqli_error($con));
        }
    } else {
        die("Error preparing statement: " . mysqli_error($con));
    }
} else {
    header('location: products.php?error=invalid_item');
    exit();
}
?>