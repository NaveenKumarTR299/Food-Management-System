<?php
include '../dbconnection/connection.php';
session_start();
// WHEN SUBMIT
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // FETCH ADMIN
    $sql = "SELECT * FROM users WHERE username='$username' AND role='admin' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        $error = "DB Error: " . mysqli_error($conn);

    } elseif (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) {

            // CREATE SESSION
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['username']   = $row['username'];

            header("Location: sidebar.php"); // ✔ GO TO DASHBOARD PAGE
            exit();

        } else {
            $error = "❌ Wrong Password!";
        }

    } else {
        $error = "❌ Admin Username Not Found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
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
            width:380px;
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 0 10px #bbb;
        }
        h2{
            text-align:center;
            color:#1a237e;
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
            cursor:pointer;
        }
        .error{
            background:#ffdada;
            padding:10px;
            color:red;
            text-align:center;
            border-radius:6px;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>🔐 Admin Login</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
