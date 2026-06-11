<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id    = $_POST['id'];
$name  = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];
$qty   = $_POST['qty'];

$found = false;

foreach ($_SESSION['cart'] as $key => $item) {
    if ($item['id'] == $id) {
        $_SESSION['cart'][$key]['qty'] += 1;
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['cart'][] = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'qty' => $qty
    ];
}

header("Location: cart.php");
exit();
?>
