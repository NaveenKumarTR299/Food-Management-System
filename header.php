<?php
include 'header.php';
include 'sidebar.php';
include '../dbconnection/connection.php';

// Validate ID
if (!isset($_GET['id'])) { die("Invalid request"); }
$id = $_GET['id'];

// Get food item
$query = mysqli_query($conn, "SELECT * FROM food_items WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) { die("Food Item Not Found"); }

// Update
if (isset($_POST['update'])) {

    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $category    = $_POST['category'];
    $stock       = $_POST['stock'];
    $available   = isset($_POST['available']) ? 1 : 0;

    if (!empty($_FILES['image']['name'])) {

        $new_image = time() . "_" . $_FILES['image']['name'];
        $temp      = $_FILES['image']['tmp_name'];

        move_uploaded_file($temp, "../admin/uploads/food/" . $new_image);

        // Delete old image
        if (!empty($data['image']) && file_exists("../admin/uploads/food/" . $data['image'])) {
            unlink("../admin/uploads/food/" . $data['image']);
        }

    } else {
        $new_image = $data['image'];
    }

    $sql = "UPDATE food_items SET 
                name='$name',
                description='$description',
                price='$price',
                category='$category',
                stock='$stock',
                available='$available',
                image='$new_image'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✔ Food Updated Successfully');window.location='manage_food.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>

<!-- ===================== CSS DESIGN ===================== -->
<style>

body {
    background: #f0f2f5;
    font-family: "Poppins", sans-serif;
}

/* PAGE TITLE */
.page-title {
    font-size: 32px;
    font-weight: 700;
    margin: 25px;
    color: #2d3436;
    text-transform: uppercase;
}

/* FORM CONTAINER */
.form-box {
    width: 75%;
    background: white;
    padding: 35px;
    margin: 0 auto;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    animation: fadeIn 0.4s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

label {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

/* INPUTS */
input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    font-size: 15px;
    border: 1px solid #ccc;
    margin-bottom: 20px;
    background: #fbfbfb;
    transition: 0.3s;
}

textarea {
    height: 140px;
}

input:focus,
textarea:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 5px rgba(76, 175, 80, 0.4);
}

/* DOUBLE IMAGE PREVIEW */
.image-section {
    display: flex;
    gap: 25px;
    align-items: center;
    margin: 20px 0;
}

.image-box {
    text-align: center;
}

.image-box img {
    width: 160px;
    height: 160px;
    border-radius: 14px;
    border: 3px solid #ddd;
    object-fit: cover;
    transition: 0.3s;
}

#previewImage {
    display: none;
    border-color: #4CAF50 !important;
}

/* FILE INPUT */
input[type="file"] {
    padding: 12px;
    border-radius: 8px;
    background: #f1f1f1;
    border: 1px solid #ccc;
    width: 100%;
}

/* BUTTON */
button {
    width: 100%;
    padding: 14px;
    background: #4CAF50;
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #3d8b41;
}

/* RESPONSIVE */
@media (max-width:850px) {
    .form-box { width: 95%; }
    .image-section { flex-direction: column; }
}

</style>

<!-- ===================== HTML FORM ===================== -->

<h2 class="page-title">Edit Food Item</h2>

<div class="form-box">

<form action="" method="POST" enctype="multipart/form-data">

    <label>Name</label>
    <input type="text" name="name" value="<?= $data['name'] ?>" required>

    <label>Description</label>
    <textarea name="description" required><?= $data['description'] ?></textarea>

    <label>Price</label>
    <input type="number" name="price" value="<?= $data['price'] ?>" required>

    <label>Category</label>
    <input type="text" name="category" value="<?= $data['category'] ?>" required>

    <label>Stock</label>
    <input type="number" name="stock" value="<?= $data['stock'] ?>" required>

    <label>Available</label>
    <input type="checkbox" name="available" <?= $data['available'] ? "checked" : "" ?>>

    <br><br>

    <label>Food Image</label>

    <div class="image-section">
        
        <!-- CURRENT IMAGE -->
        <div class="image-box">
            <p><b>Current Image</b></p>
            <img src="../admin/uploads/food/<?= $data['image'] ?>" id="currentImage">
        </div>

        <!-- NEW PREVIEW IMAGE -->
        <div class="image-box">
            <p><b>New Image Preview</b></p>
            <img id="previewImage">
        </div>

    </div>

    <input type="file" name="image" id="imageInput" accept="image/*">

    <button type="submit" name="update">Update Food</button>

</form>

</div>

<!-- ===================== JS: LIVE IMAGE PREVIEW ===================== -->
<script>
document.getElementById("imageInput").addEventListener("change", function(event){

    const file = event.target.files[0];
    const preview = document.getElementById("previewImage");
    const current = document.getElementById("currentImage");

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

<?php include 'footer.php'; ?>
