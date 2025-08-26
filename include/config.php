<?php  
$connection = mysqli_connect("localhost", "root", "", "donatetheblood");

if (!$connection) {
    die("Database is not connected!!! " . mysqli_connect_error());
}
?>