<?php
<?php
require("includes/common.php");

if($con) {
    echo "Connected successfully to database: " . $database;
} else {
    echo "Connection failed: " . mysqli_connect_error();
}
?>