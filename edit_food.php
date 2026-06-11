<?php
session_start();
include '../dbconnection/connection.php';

if (!isset($_SESSION['admin_id'])) {
    die("Access Denied");
}

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$order_id = intval($_GET['id']);

// 1. Delete order items first (FK constraint)
mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $order_id");

// 2. Delete main order
if (mysqli_query($conn, "DELETE FROM orders WHERE id = $order_id")) {
    header("Location: manage_order.php?msg=deleted");
    exit();
} else {
    echo "Error deleting order: " . mysqli_error($conn);
}
?>
