<?php 
session_start();
include 'header.php'; 
include 'sidebar.php';
include '../dbconnection/connection.php';

// ADMIN LOGIN CHECK
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* ===========================
   FETCH COUNTS FROM DATABASE
=========================== */

// Total Foods
$foodCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM food_items"))['total'];

// Total Users
$userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];

// Total Orders
$orderCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];


/* ===========================
   FETCH LATEST 5 ORDERS
=========================== */
$orders = mysqli_query($conn, "
    SELECT orders.id, users.name, orders.total_amount, orders.order_status 
    FROM orders 
    JOIN users ON orders.user_id = users.id 
    ORDER BY orders.id DESC LIMIT 5
");

/* ===========================
   FETCH LAST 7 DAYS ORDER COUNT (Chart)
=========================== */

// Dummy chart data (You can change with real data later)
$chartData = [12, 19, 7, 15, 22, 18, 10];

?>

<style>
body { margin:0; background:#eef1f7; font-family:Arial; }

/* SIDEBAR */
.sidebar {
    width:240px; background:#1e272e; color:white;
    height:100vh; position:fixed; padding:20px;
    transition:0.3s;
}
.sidebar.closed { transform:translateX(-260px); }
.menu-link {
    color:#dfe6e9; text-decoration:none; padding:12px 15px;
    display:block; border-radius:10px; margin-bottom:12px;
}
.menu-link:hover { background:#2d3436; }

/* TOPBAR */
.topbar {
    margin-left:240px; padding:15px 30px;
    background:white; font-size:22px; display:flex; align-items:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    transition:0.3s;
}
.topbar.shift { margin-left:0; }
.menu-btn { font-size:28px; cursor:pointer; margin-right:20px; }

/* CONTENT */
.content {
    margin-left:260px; padding:30px;
    transition:0.3s;
}
.content.shift { margin-left:20px; }

/* CARDS */
.card {
    background:white; padding:20px; border-radius:15px;
    width:250px; display:inline-block; margin-right:20px;
    margin-bottom:20px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    text-align:center;
}
.card img { width:80px; }

/* ORDERS TABLE */
.order-box {
    background:white; padding:20px; margin-top:20px;
    border-radius:15px; width:95%;
}
.order-box table { width:100%; border-collapse:collapse; }
.order-box th, .order-box td {
    padding:10px; border-bottom:1px solid #ddd;
}

/* CHART BOX */
.chart-box {
    background:white; padding:20px; margin-top:20px;
    border-radius:15px; width:95%;
}
</style>


<!-- TOPBAR -->
<div class="topbar" id="topbar">
    <span class="menu-btn" onclick="toggleSidebar()">☰</span>
    Welcome, <?php echo $_SESSION['admin_name']; ?> 👋
</div>

<!-- CONTENT -->
<div class="content" id="content">

    <!-- CARDS -->
    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/1046/1046857.png">
        <h3>Total Foods</h3>
        <p><?= $foodCount ?></p>
    </div>

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/1161/1161388.png">
        <h3>Total Users</h3>
        <p><?= $userCount ?></p>
    </div>

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/3500/3500833.png">
        <h3>Total Orders</h3>
        <p><?= $orderCount ?></p>
    </div>


    <!-- LATEST ORDERS -->
    <div class="order-box">
        <h3>🛒 Latest Orders</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>

            <?php while($o = mysqli_fetch_assoc($orders)) { ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td><?= $o['name'] ?></td>
                <td>₹<?= $o['total_amount'] ?></td>
                <td><?= ucfirst($o['order_status']) ?></td>
            </tr>
            <?php } ?>
        </table>

    </div>


    <!-- CHART -->
    <div class="chart-box">
        <h3>📈 Orders Chart</h3>
        <canvas id="ordersChart"></canvas>
    </div>

</div>


<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let ordersData = <?= json_encode($chartData) ?>;

// Load chart
const ctx = document.getElementById('ordersChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{
            label: 'Orders',
            data: ordersData,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
        }]
    },
    options: { responsive: true }
});
</script>


<script>
// Sidebar Toggle Function
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("closed");
    document.getElementById("topbar").classList.toggle("shift");
    document.getElementById("content").classList.toggle("shift");
}
</script>

<?php include 'footer.php'; ?>
