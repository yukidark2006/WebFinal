<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "personalweb_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("<p style='color:red;'> Connection failed: " . mysqli_connect_error() . "</p>");
} 
?>

