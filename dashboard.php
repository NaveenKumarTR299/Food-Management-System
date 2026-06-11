<?php
session_start();
include '../dbconnection/connection.php';

// Check login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Fetch admin data from USERS table
$q = mysqli_query($conn, "SELECT * FROM users WHERE id = $admin_id AND role='admin'");
$admin = mysqli_fetch_assoc($q);

if (!$admin) {
    die("Admin not found in users table!");
}

// Update Profile
$msg = "";
if (isset($_POST['update'])) {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $bio     = mysqli_real_escape_string($conn, $_POST['bio']);

    $newImage = $admin['photo'];

    // PHOTO UPLOAD
    if (!empty($_FILES['photo']['name'])) {

        $imageName = time() . "_" . $_FILES['photo']['name'];
        $temp = $_FILES['photo']['tmp_name'];

        $path = "../admin/uploads/profile/";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        move_uploaded_file($temp, $path . $imageName);

        // Delete old photo
        if (!empty($admin['photo']) && file_exists($path . $admin['photo'])) {
            unlink($path . $admin['photo']);
        }

        $newImage = $imageName;
    }

    // Update Query
    $update = mysqli_query($conn, "
        UPDATE users SET
            name='$name',
            phone='$phone',
            address='$address',
            bio='$bio',
            photo='$newImage'
        WHERE id=$admin_id
    ");

    if ($update) {
        $msg = "Profile Updated Successfully!";
        
        $_SESSION['admin_name']  = $name;
        $_SESSION['admin_photo'] = $newImage;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile</title>

<style>

body {
    background: #ecf0f1;
    font-family: "Poppins", sans-serif;
}

.profile-card {
    width: 600px;
    background: white;
    padding: 25px;
    margin: 40px auto;
    border-radius: 14px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 15px;
}

.profile-img {
    width: 140px;
    height:140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #4CAF50;
    display: block;
    margin: 10px auto 20px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0 16px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}

input:focus, textarea:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 5px rgba(76,175,80,0.3);
}

button {
    width: 100%;
    padding: 12px;
    background: #27ae60;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    cursor: pointer;
    margin-top: 10px;
    font-weight: 600;
}

button:hover {
    background: #1e874b;
}

.msg {
    background: #d4f8d4;
    padding: 10px;
    margin-bottom: 15px;
    color: green;
    text-align: center;
    border-radius: 6px;
}

#previewImg {
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    display:none;
    margin:15px auto;
    border:3px solid #3498db;
}

</style>
</head>

<body>

<div class="profile-card">

    <h2>Admin Profile</h2>

    <?php if($msg != "") echo "<div class='msg'>$msg</div>"; ?>

    <img src="../admin/uploads/profile/<?= $admin['photo'] ?>" 
         class="profile-img"
         id="currentImg"
         onerror="this.src='https://i.ibb.co/Fs1rQKs/avatar.png'">

    <img id="previewImg">

    <form method="POST" enctype="multipart/form-data">

        <label>Name</label>
        <input type="text" name="name" value="<?= $admin['name'] ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= $admin['phone'] ?>">

        <label>Address</label>
        <textarea name="address"><?= $admin['address'] ?></textarea>

        <label>Bio</label>
        <textarea name="bio" rows="3"><?= $admin['bio'] ?></textarea>

        <label>Change Profile Photo</label>
        <input type="file" name="photo" id="photoInput" accept="image/*">

        <button type="submit" name="update">Update Profile</button>
    </form>

</div>

<script>
document.getElementById("photoInput").addEventListener("change", function(e){
    const file = e.target.files[0];
    const preview = document.getElementById("previewImg");
    const current = document.getElementById("currentImg");

    if(file){
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
        current.style.opacity = "0.3";
    } else {
        preview.style.display = "none";
        current.style.opacity = "1";
    }
});
</script>

</body>
</html>
