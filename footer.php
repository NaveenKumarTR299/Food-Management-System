<?php
session_start();
include '../dbconnection/connection.php';

// Must be admin
if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized access");
}

if (!isset($_GET['id'])) {
    die("User ID missing!");
}

$user_id = intval($_GET['id']);

// Prevent admin from deleting himself
if ($user_id == $_SESSION['admin_id']) {
    header("Location: manage_user.php?error=You cannot delete your own account");
    exit();
}

// DELETE USER SAFELY
$sql = "DELETE FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $user_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: manage_user.php?msg=User+Deleted+Successfully");
    exit();
} else {
    die("Delete Failed: " . mysqli_error($conn));
}
