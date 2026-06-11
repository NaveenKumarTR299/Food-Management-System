<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$id = $_GET['id'];
$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id=$id")
);
$items = mysqli_query($conn, 
    "SELECT * FROM order_items WHERE order_id=$id");
?>

<h2>Order #<?= $order['id'] ?></h2>

<p><b>User ID:</b> <?= $order['user_id'] ?></p>
<p><b>Total:</b> <?= $order['total_amount'] ?></p>
<p><b>Status:</b> <?= $order['order_status'] ?></p>

<h3>Items:</h3>
<table border="1" width="100%" cellpadding="10">
<tr>
    <th>Food ID</th><th>Qty</th><th>Price</th>
</tr>

<?php while($i = mysqli_fetch_assoc($items)) { ?>
<tr>
    <td><?= $i['food_id'] ?></td>
    <td><?= $i['quantity'] ?></td>
    <td><?= $i['price'] ?></td>
</tr>
<?php } ?>

</table>

<?php include 'footer.php'; ?>
