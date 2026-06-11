<?php 
// HEADER & SIDEBAR
include 'header.php'; 
include 'sidebar.php'; 
include '../dbconnection/connection.php';

// --------- FILTERS / SEARCH ----------
$status_filter       = $_GET['status'] ?? '';
$payment_filter      = $_GET['payment_status'] ?? '';
$search              = trim($_GET['search'] ?? '');
$date_from           = $_GET['date_from'] ?? '';
$date_to             = $_GET['date_to'] ?? '';

// protection
$status_whitelist  = ['','pending','preparing','on_the_way','delivered','cancelled'];
$pay_whitelist     = ['','pending','completed','failed'];

if (!in_array($status_filter, $status_whitelist))  $status_filter = '';
if (!in_array($payment_filter, $pay_whitelist))    $payment_filter = '';

// --------- BUILD QUERY ----------
$where = " WHERE 1=1 ";

if ($status_filter != '')      $where .= " AND o.order_status='$status_filter' ";
if ($payment_filter != '')     $where .= " AND o.payment_status='$payment_filter' ";
if ($search != '')             $where .= " AND (o.id LIKE '%$search%' OR u.name LIKE '%$search%' OR u.phone LIKE '%$search%') ";
if ($date_from != '')          $where .= " AND DATE(o.order_time) >= '$date_from' ";
if ($date_to != '')            $where .= " AND DATE(o.order_time) <= '$date_to' ";

// FINAL QUERY
$orders_sql = "
    SELECT o.*, u.name AS username, u.phone AS userphone
    FROM orders o
    JOIN users u ON o.user_id = u.id
    $where
    ORDER BY o.id DESC
";
$orders = mysqli_query($conn, $orders_sql);

// stats
$total_orders     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"))['c'];
$delivered_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE order_status='delivered'"))['c'];
$pending_orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE order_status='pending'"))['c'];
$failed_payments  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE payment_status='failed'"))['c'];
?>

<!-- CLEAN MINIMAL CSS -->
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{background:#f5f6fa;}

.container{
    margin:25px 25px 25px 270px;
    background:#fff;
    padding:25px;
    border-radius:12px;
    border:1px solid #e6e6e6;
}

/* HEADER */
.page-header h2{
    font-size:26px;
    font-weight:600;
    color:#333;
}

/* STATS */
.stats-row{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
    margin:20px 0;
}
.stats-card{
    background:#fff;
    border:1px solid #e6e6e6;
    border-radius:10px;
    padding:14px;
    text-align:center;
}
.stats-label{font-size:13px;color:#777;}
.stats-value{font-size:22px;font-weight:700;color:#333;}

/* FILTER */
.filter-bar{
    background:#fff;
    border:1px solid #e6e6e6;
    padding:12px;
    border-radius:10px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.filter-group label{font-size:13px;color:#555;}
.filter-bar input, .filter-bar select{
    padding:6px 8px;
    border:1px solid #d2d2d2;
    border-radius:6px;
}

/* BUTTONS */
.btn-filter{
    background:#007bff;color:#fff;
    padding:7px 12px;
    border-radius:6px;
    border:none;
}
.btn-reset{
    background:#ececec;color:#333;
    padding:7px 12px;
    border-radius:6px;
}

/* TABLE */
.table-wrapper{margin-top:15px;overflow-x:auto;}
.table-custom{width:100%;border-collapse:collapse;font-size:13px;}
.table-custom thead{background:#f0f2f5;}
.table-custom th{padding:12px;color:#333;text-transform:uppercase;}
.table-custom td{padding:12px;border-bottom:1px solid #efefef;}
.table-custom tbody tr:hover{background:#f8f9fc;}

/* ITEMS BOX */
.items-box{
    background:#fafafa;
    padding:8px;
    border-radius:6px;
    border:1px solid #ececec;
}

/* BADGES */
.order-badge{
    padding:4px 8px;
    border-radius:5px;
    font-size:11px;
    font-weight:500;
}
.bg-success{background:#d4edda;color:#155724;}
.bg-warning{background:#fff3cd;color:#856404;}
.bg-danger{background:#f8d7da;color:#721c24;}
.bg-primary{background:#cce5ff;color:#004085;}
.bg-info{background:#d1ecf1;color:#0c5460;}
.bg-secondary{background:#e2e3e5;color:#6c757d;}

.btn{padding:6px 10px;border-radius:6px;font-size:12px;text-decoration:none;}
.btn-primary{background:#007bff;color:#fff;}
.btn-danger{background:#dc3545;color:#fff;}
.btn-primary:hover,.btn-danger:hover{opacity:.85;}

@media(max-width:768px){
    .container{margin:10px;padding:15px;}
}
</style>

<div class="container">

    <div class="page-header">
        <h2>📦 Manage Orders</h2>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg']=="deleted"){ ?>
        <div style="background:#d4edda;padding:10px;border-radius:6px;color:#155724;margin-bottom:15px;">
            Order deleted successfully!
        </div>
    <?php } ?>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stats-card"><div class="stats-label">Total Orders</div><div class="stats-value"><?= $total_orders ?></div></div>
        <div class="stats-card"><div class="stats-label">Delivered</div><div class="stats-value"><?= $delivered_orders ?></div></div>
        <div class="stats-card"><div class="stats-label">Pending</div><div class="stats-value"><?= $pending_orders ?></div></div>
        <div class="stats-card"><div class="stats-label">Failed Payments</div><div class="stats-value"><?= $failed_payments ?></div></div>
    </div>

    <!-- FILTER -->
    <form method="GET" class="filter-bar">
        <div class="filter-group">
            <label>Status:</label>
            <select name="status">
                <option value="">All</option>
                <option value="pending"   <?= $status_filter=='pending'?'selected':'' ?>>Pending</option>
                <option value="preparing" <?= $status_filter=='preparing'?'selected':'' ?>>Preparing</option>
                <option value="on_the_way"<?= $status_filter=='on_the_way'?'selected':'' ?>>On The Way</option>
                <option value="delivered" <?= $status_filter=='delivered'?'selected':'' ?>>Delivered</option>
                <option value="cancelled" <?= $status_filter=='cancelled'?'selected':'' ?>>Cancelled</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Payment:</label>
            <select name="payment_status">
                <option value="">All</option>
                <option value="completed" <?= $payment_filter=='completed'?'selected':'' ?>>Completed</option>
                <option value="pending"   <?= $payment_filter=='pending'?'selected':'' ?>>Pending</option>
                <option value="failed"    <?= $payment_filter=='failed'?'selected':'' ?>>Failed</option>
            </select>
        </div>

        <div class="filter-group">
            <label>From:</label>
            <input type="date" name="date_from" value="<?= $date_from ?>">
        </div>

        <div class="filter-group">
            <label>To:</label>
            <input type="date" name="date_to" value="<?= $date_to ?>">
        </div>

        <div class="filter-group">
            <label>Search:</label>
            <input type="text" name="search" placeholder="Order ID / Name / Phone" value="<?= $search ?>">
        </div>

        <button class="btn-filter">Apply</button>
        <a href="manage_order.php" class="btn-reset">Reset</a>
    </form>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>User</th>
                    <th>Phone</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                if ($orders && mysqli_num_rows($orders) > 0) {
                    while ($o = mysqli_fetch_assoc($orders)) {

                        $items = mysqli_query($conn, "
                            SELECT oi.*, f.name AS foodname 
                            FROM order_items oi
                            JOIN food_items f ON oi.food_id=f.id
                            WHERE oi.order_id={$o['id']}
                        ");
                ?>
                <tr>
                    <td><b>#<?= $o['id'] ?></b></td>

                    <td><?= $o['username'] ?><br>
                        <span style="color:#777;font-size:12px;">User ID: <?= $o['user_id'] ?></span>
                    </td>

                    <td><?= $o['userphone'] ?></td>
                    <td>
                        <div class="items-box">
                            <?php while($it=mysqli_fetch_assoc($items)){ ?>
                                <div>
                                    <b><?= $it['foodname'] ?></b>
                                    (<?= $it['quantity'] ?> × ₹<?= $it['price'] ?>)
                                    = <b>₹<?= $it['quantity']*$it['price'] ?></b>
                                </div>
                            <?php } ?>
                        </div>
                    </td>

                    <td><b>₹<?= $o['total_amount'] ?></b></td>

                    <td>
                        <b><?= $o['payment_method'] ?></b><br>

                        <?php if($o['payment_status']=="completed"){ ?>
                            <span class="order-badge bg-success">PAID</span>
                        <?php } elseif($o['payment_status']=="pending"){ ?>
                            <span class="order-badge bg-warning">PENDING</span>
                        <?php } else { ?>
                            <span class="order-badge bg-danger">FAILED</span>
                        <?php } ?>
                    </td>

                    <td>
                        <?php 
                        if($o['order_status']=="delivered") echo "<span class='order-badge bg-success'>DELIVERED</span>";
                        elseif($o['order_status']=="preparing") echo "<span class='order-badge bg-info'>PREPARING</span>";
                        elseif($o['order_status']=="on_the_way") echo "<span class='order-badge bg-primary'>ON THE WAY</span>";
                        elseif($o['order_status']=="pending") echo "<span class='order-badge bg-warning'>PENDING</span>";
                        else echo "<span class='order-badge bg-secondary'>{$o['order_status']}</span>";
                        ?>
                    </td>

                    <td><?= $o['order_time'] ?></td>

                    <td>
                        <a href="view_order.php?id=<?= $o['id'] ?>" class="btn btn-primary">View</a>
                        <a href="delete_order.php?id=<?= $o['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this order?');">Delete</a>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="9" style="text-align:center;padding:25px;color:#777;">No orders found.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'footer.php'; ?>
