<?php
session_start();
include '../dbconnection/connection.php';

// Check login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check ID
if (!isset($_GET['id'])) {
    die("Food ID is missing!");
}

$id = intval($_GET['id']);

// Fetch image
$q = mysqli_query($conn, "SELECT image FROM food_items WHERE id=$id");

if (!$q || mysqli_num_rows($q) == 0) {
    die("Food item not found!");
}

$r = mysqli_fetch_assoc($q);

// Delete image if exists
$imagePath = "../uploads/" . $r['image'];

if (file_exists($imagePath)) {
    unlink($imagePath);
}

// Delete food from DB
$delete = mysqli_query($conn, "DELETE FROM food_items WHERE id=$id");

if ($delete) {
    header("Location: manage_food.php?msg=Food Deleted");
    exit();
} else {
    die("Delete Failed: " . mysqli_error($conn));
}
?>
