<?php
session_start();
include '../dbconnection/connection.php';

// 🚨 ADMIN LOGIN CHECK
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";
$error = "";

if (isset($_POST['submit'])) {

    // Secure input
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price       = mysqli_real_escape_string($conn, trim($_POST['price']));
    $category    = mysqli_real_escape_string($conn, trim($_POST['category']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));

    // IMAGE UPLOAD
    $image = $_FILES['image']['name'];
    $temp  = $_FILES['image']['tmp_name'];
    $size  = $_FILES['image']['size'];

    // Allowed extensions
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        $error = "❌ Only JPG, JPEG, PNG, and WEBP formats allowed!";

    } elseif ($size > 2 * 1024 * 1024) {
        $error = "❌ Image too large! Maximum 2MB allowed.";

    } else {

        // AUTO CREATE FOLDER IF NOT EXISTS
        $upload_dir = "../admin/uploads/food/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate new safe file name
        $new_image = time() . "_" . rand(1000, 9999) . "." . $ext;
        $folder = $upload_dir . $new_image;

        // Upload image
        if (move_uploaded_file($temp, $folder)) {

            // Insert into DB
            $sql = "INSERT INTO food_items (name, price, category, description, image, created_by)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sdsssi", 
                $name, 
                $price, 
                $category, 
                $description, 
                $new_image, 
                $_SESSION['admin_id']
            );

            if (mysqli_stmt_execute($stmt)) {
                $msg = "✅ Food Item Added Successfully!";
            } else {
                $error = "❌ Database Error: " . mysqli_error($conn);
            }

        } else {
            $error = "❌ Failed to upload image!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Food Item</title>

<style>
/* ===== GLOBAL ===== */
body {
    margin: 0;
    background: #f1f2f6;
    font-family: Poppins, Arial;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 240px;
    background: #1e272e;
    height: 100vh;
    position: fixed;
    color: white;
    padding: 25px 20px;
    box-shadow: 3px 0 10px rgba(0,0,0,0.3);
    border-right: 3px solid #00000022;
}

.sidebar h2 { text-align: center; margin-bottom: 25px; }

.sidebar a {
    text-decoration: none;
    color: #dfe6e9;
    display: block;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    transition: 0.3s;
    font-size: 15px;
}

.sidebar a:hover {
    background: #2d3436;
    padding-left: 20px;
}

/* ===== TOPBAR ===== */
.topbar {
    margin-left: 240px;
    background: #fff;
    padding: 18px 30px;
    font-size: 22px;
    font-weight: bold;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.08);
}

/* ===== CONTENT ===== */
.content {
    margin-left: 260px;
    padding: 30px;
}

/* ===== FORM BOX ===== */
.box {
    width: 500px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px #ccc;
}

/* ===== INPUTS ===== */
input, textarea, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
}

button {
    background: #00b894;
    color: white;
    padding: 12px;
    width: 100%;
    border: 0;
    border-radius: 6px;
    font-size: 17px;
    cursor: pointer;
    font-weight: 600;
}

button:hover {
    background: #019875;
}

/* ===== MESSAGE BOX ===== */
.msg {
    background: #d4ffd4;
    padding: 10px;
    text-align: center;
    color: green;
    font-weight: bold;
    border-radius: 8px;
    margin-bottom: 15px;
}

.error {
    background: #ffd6d6;
    padding: 10px;
    text-align: center;
    color: red;
    font-weight: bold;
    border-radius: 8px;
    margin-bottom: 15px;
}

/* ===== PREVIEW IMAGE ===== */
#previewImage {
    width: 150px;
    height: 150px;
    border-radius: 10px;
    border: 2px solid #00b894;
    object-fit: cover;
    display: none;
    margin-top: 10px;
}

</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h2>🍽️ Admin Panel</h2>
    <a href="index.php">🏠 Dashboard</a>
    <a href="manage_food.php">🍔 Manage Food</a>
    <a href="add_food.php">➕ Add Food</a>
    <a href="manage_user.php">👥 Manage Users</a>
    <a href="manage_order.php">📦 Manage Orders</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- ===== TOPBAR ===== -->
<div class="topbar">➕ Add New Food Item</div>

<!-- ===== CONTENT ===== -->
<div class="content">
    <div class="box">

        <?php if ($msg != "") echo "<div class='msg'>$msg</div>"; ?>
        <?php if ($error != "") echo "<div class='error'>$error</div>"; ?>

        <form action="" method="POST" enctype="multipart/form-data">

            <label>Food Name</label>
            <input type="text" name="name" required>

            <label>Price</label>
            <input type="number" name="price" step="0.01" required>

            <label>Category</label>
            <select name="category" required>
                <option value="Fast Food">Fast Food</option>
                <option value="Fast Food">Drink</option>
                <option value="Veg">Veg</option>
                <option value="Non-Veg">Non-Veg</option>
                <option value="Snacks">Snacks</option>
                <option value="Dessert">Dessert</option>
            </select>

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <label>Upload Image</label>
            <input type="file" name="image" id="imageInput" accept="image/*" required>

            <!-- LIVE PREVIEW IMAGE -->
            <img id="previewImage">

            <button type="submit" name="submit">Add Food Item</button>
        </form>
    </div>
</div>

<!-- ===== JS FOR LIVE IMAGE PREVIEW ===== -->
<script>
document.getElementById("imageInput").addEventListener("change", function(event) {

    const file = event.target.files[0];
    const preview = document.getElementById("previewImage");

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block"; // show preview
    } else {
        preview.style.display = "none"; 
    }
});
</script>

</body>
</html>
