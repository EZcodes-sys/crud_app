<?php
// dbconnection.php — Database Layer
$host     = "localhost";
$username = "root";
$password = "";
$database = "distributed_db";

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
