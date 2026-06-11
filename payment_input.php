<?php
$host = "localhost";
$user = "root";        // DEFAULT XAMPP USER
$pass = "";            // NO PASSWORD
$db   = "foodapp";     // your database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
