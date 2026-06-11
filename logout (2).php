function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            let lat = position.coords.latitude;
            let lng = position.coords.longitude;

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
            document.getElementById("location_box").value = "Lat: " + lat + " , Lng: " + lng;
        });
    } else {
        alert("Your device does not support GPS");
    }
}

function selectPayment(method, element) {

    document.getElementById("payment_method").value = method;

    let boxes = document.getElementsByClassName("payment-box");
    for (let b of boxes) b.classList.remove("selected");
    element.classList.add("selected");

    // 🔥 Payment Redirection Based on Selected Method
    if (method === "PhonePe") {
        window.location.href = "phonepe://pay";
    }
    else if (method === "Google Pay") {
        window.location.href = "tez://upi/pay";
    }
    else if (method === "Paytm") {
        window.location.href = "paytm://pay";
    }
    else if (method === "Debit Card" || method === "Credit Card") {
        alert("Redirecting to card payment gateway...");
        window.location.href = "https://secure-card-payment.com";
    }
    else if (method === "COD") {
        alert("Cash on Delivery selected. Continue to place order.");
    }
}
