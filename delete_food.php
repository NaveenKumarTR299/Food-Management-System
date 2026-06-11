<?php
session_start();
include '../dbconnection/connection.php';

$msg = "";
$error = "";
$inputData = "";

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Safe input escaping
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);

    // Display entered input values
    $inputData = "
        <div class='box-data'>
            <h4>📌 Admin Input Data</h4>
            Name: $name <br>
            Email: $email <br>
            Username: $username <br>
            Phone: $phone <br>
        </div>
    ";

    // Check duplicate user
    $check = mysqli_query($conn,
        "SELECT id FROM users WHERE email='$email' OR username='$username' LIMIT 1"
    );

    if (mysqli_num_rows($check) > 0) {
        $error = "❌ Email ಅಥವಾ Username Already ಇದೆ!";
    } else {

        // Encrypt password
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        // Insert admin to DB
        $sql = "INSERT INTO users 
                (name, email, username, password, phone, address, photo, role, status)
                VALUES 
                ('$name', '$email', '$username', '$hashed', '$phone', '', 'default.jpg', 'admin', 'active')";

        if (mysqli_query($conn, $sql)) {

            // SUCCESS + AUTO REDIRECT
            $msg = "✔ Admin Registration Successful! Redirecting to Login...";
            header("refresh:3; url=admin_login.php");

        } else {
            $error = "❌ Registration Failed. SQL Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Register</title>
<style>
body{
    background:#f4f4f4;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box{
    width:400px;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 0 10px #bbb;
}
.box-data{
    background:#eef7ff;
    padding:10px;
    border-left:5px solid #1a237e;
    margin-bottom:15px;
    border-radius:6px;
}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #aaa;
}
button{
    background:#1a237e;
    color:white;
    padding:12px;
    width:100%;
    border:0;
    border-radius:6px;
    font-weight:bold;
}
.msg{
    background:#d4ffd4;
    padding:12px;
    color:green;
    text-align:center;
    border-radius:6px;
}
.error{
    background:#ffdada;
    padding:12px;
    color:red;
    text-align:center;
    border-radius:6px;
}
</style>
</head>

<body>

<div class="box">
<h2>🛡 Admin Register</h2>

<?php 
    if ($inputData != "") echo $inputData; 

    if ($msg != "") {
        echo "<div class='msg'>$msg</div>";

        // CLICKABLE LOGIN BUTTON
        echo "<a href='admin_login.php'>
                <button style='background:green;margin-bottom:10px;width:100%;border-radius:6px;padding:10px;border:0;color:white;font-weight:bold;'>
                    Go to Login
                </button>
              </a>";
    }

    if ($error != "") echo "<div class='error'>$error</div>"; 
?>

<form method="POST">

    <input type="text" name="name" placeholder="Full Name" required>

    <input type="text" name="username" placeholder="Admin Username" required>

    <input type="email" name="email" placeholder="Admin Email" required>

    <input type="text" name="phone" placeholder="Phone Number" required>

    <input type="password" name="password" placeholder="Create Password" required>

    <button type="submit">Register Admin</button>

</form>

<br>

<!-- PERMANENT login button -->
<a href="admin_login.php" style="text-decoration:none;">
    <button style="background:#000;margin-top:10px;width:100%;padding:10px;color:white;border-radius:6px;border:0;">
        Already Registered? Login
    </button>
</a>

</div>

</body>
</html>
