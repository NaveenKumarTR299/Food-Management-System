// REMOVE ITEM FROM CART
function removeItem(id) {
    window.location.href = "remove_cart.php?id=" + id;
}

// INCREASE QTY
function increaseQty(id) {
    window.location.href = "update_qty.php?id=" + id + "&action=plus";
}

// DECREASE QTY
function decreaseQty(id) {
    window.location.href = "update_qty.php?id=" + id + "&action=minus";
}
