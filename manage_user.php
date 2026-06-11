<?php 
// ================= HEADER + SIDEBAR + DB ===================
include 'header.php'; 
include 'sidebar.php'; 
include '../dbconnection/connection.php'; 
?>

<style>
/* ==========================================================
   GLOBAL 
   ========================================================== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body {
    background: #f0f2f5;
    color: #333;
}

/* ==========================================================
   PAGE TITLE (FIXED AND DESIGNED)
   ========================================================== */
/* PAGE TITLE FIXED BELOW SIDEBAR */
.title {
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;

    margin-left: 260px;   /* Shift right (sidebar = 240px) */
    margin-top: 25px;
    margin-bottom: 20px;

    text-transform: uppercase;
    letter-spacing: 1px;
}


.title::after {
    content: "";
    width: 90px;
    height: 4px;
    background: #4CAF50;
    display: block;
    margin: 8px auto 0;
    border-radius: 4px;
}

/* ==========================================================
   WRAPPER BOX
   ========================================================== */
.container-box {
    padding: 15px;
    margin-left: 250px; /* Makes space for sidebar */
}

/* ==========================================================
   TABLE WRAPPER
   ========================================================== */
.table-container {
    width: 100%;
    overflow-x: auto;
    padding: 15px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    animation: fadeIn 0.4s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ==========================================================
   FOOD TABLE
   ========================================================== */
.food-table {
    width: 100%;
    border-collapse: collapse;
}

.food-table th {
    background: linear-gradient(135deg, #4CAF50, #2e7d32);
    color: white;
    padding: 14px;
    font-size: 15px;
    text-transform: uppercase;
}

.food-table td {
    padding: 14px;
    font-size: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.food-table tr:hover {
    background: #f7f7f7;
}

/* ==========================================================
   IMAGE BOX
   ========================================================== */
.food-img {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #ddd;
    transition: 0.3s ease;
}

.food-img:hover {
    transform: scale(1.12);
}

/* ==========================================================
   ACTION BUTTONS
   ========================================================== */
.edit-btn,
.delete-btn {
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s;
}

.edit-btn { background: #2196F3; }
.edit-btn:hover { background: #0a7bce; }

.delete-btn { background: #e53935; }
.delete-btn:hover { background: #c62828; }


/* Responsive */
@media (max-width: 900px) {
    .title { font-size: 22px; }
    .container-box { margin-left: 0; }
    .food-img { width: 55px; height: 55px; }
    .food-table td, .food-table th { font-size: 13px; }
}
</style>

<!-- ==========================================================
     PAGE TITLE
     ========================================================== -->
<h2 class="title">Manage Food</h2>

<div class="container-box">

<?php
// ==========================================================
// FETCH FOOD DATA
// ==========================================================
$data = mysqli_query($conn, "SELECT * FROM food_items ORDER BY id DESC");

/* ==========================================================
   IMAGE FINDER
   ========================================================== */
function findImage($img) {

    $paths = [
        "../admin/uploads/food/$img",   // main
        "../uploads/$img",
        "../uploads/food/$img",
        "uploads/$img",
        "images/$img"
    ];

    foreach ($paths as $p) {
        if (file_exists($p)) return $p;
    }

    return "https://via.placeholder.com/80?text=No+Image";
}
?>

<!-- ==========================================================
     TABLE CONTENT
     ========================================================== -->
<div class="table-container">
<table class="food-table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php while ($r = mysqli_fetch_assoc($data)) {

    $imgPath = findImage($r['image']);
?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= $r['name'] ?></td>
    <td><?= $r['category'] ?></td>
    <td>₹<?= number_format($r['price'], 2) ?></td>
    <td><?= $r['stock'] ?></td>

    <td><img src="<?= $imgPath ?>" class="food-img"></td>

    <td>
        <a href="edit_food.php?id=<?= $r['id'] ?>" class="edit-btn">Edit</a>
        <a href="delete_food.php?id=<?= $r['id'] ?>" class="delete-btn"
           onclick="return confirm('Delete this food?');">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</div>

<?php include 'footer.php'; ?>
