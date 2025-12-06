<?php
$host = "localhost";
$user = "root";
$pass = "041704";
$dbname = "transitflow";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
