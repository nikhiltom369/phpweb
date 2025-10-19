<?php
$hostname = "localhost";
$username = "root";  // default XAMPP username
$password = "";      // default XAMPP password is blank
$database = "store"; // your database name

// Create connection
$con = mysqli_connect($hostname, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start the session

?>