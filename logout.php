<?php
// SAFE SESSION START – avoids duplicate error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// include DB connection once
include '../dbconnection/connection.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body { font-family: Arial; background: #f1f1f1; margin: 0; padding: 0; }
        .header { 
            background: #0984e3; 
            padding: 15px; 
            color: white; 
            font-size: 22px; 
            font-weight: bold; 
        }
        .container { display: flex; }
    </style>
</head>
<body>

<div class="header">FOOD APP – Admin Panel</div>
<div class="container">
