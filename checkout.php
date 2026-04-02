<?php
session_start();

// Total amount calculation
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
}

// Merchant UPI details
$merchant_vpa = "sajirastore@upi";
$merchant_name = "Sajira Store";
$currency = "INR";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Sajira</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 800px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
h2 {
    margin-bottom: 20px;
}
.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.cart-item img {
    width: 80px;
    height: 100px;
    object-fit: cover;
    border-radius: 6px;
    margin-right: 15px;
}
.item-info h4 {
    margin: 0;
}
.item-info p {
    margin: 5px 0;
}
.total {
    font-weight: bold;
    text-align: right;
    margin-top: 20px;
    font-size: 18px;
}
.payment-section {
    margin-top: 30px;
}
.payment-option {
    margin: 10px 0;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    cursor: pointer;
    transition: 0.3s;
}
.payment-option:hover {
    border-color: orange;
    background: #fff3e0;
}
#upi-section {
    margin-top: 20px;
    display: none;
    text-align: center;
}
#upi-section img {
    width: 150px;
    height: 150px;
    margin-top: 10px;
}
.checkout-btn {
    margin-top: 20px;
    padding: 12px 25px;
    background: orange;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
}
.checkout-btn:hover {
    background: #e68a00;
}
</style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>

    <?php if(count($_SESSION['cart']) > 0): ?>
        <?php foreach($_SESSION['cart'] as $item): ?>
        <div class="cart-item">
            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
            <div class="item-info">
                <h4><?php echo $item['name']; ?></h4>
                <p>Size: <?php echo $item['size'] ?? '-'; ?></p>
                <p>₹<?php echo $item['price']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="total">
            Total: ₹<?php echo $total; ?>
        </div>

        <div class="payment-section">
            <h3>Select Payment Method</h3>
            <div class="payment-option">
                <input type="radio" name="payment" value="cod" id="cod" checked> Cash on Delivery (COD)
            </div>
            <div class="payment-option">
                <input type="radio" name="payment" value="upi" id="upi"> Pay via UPI
            </div>

            <div id="upi-section">
                <p>Scan QR or click link to pay via UPI:</p>
                <?php 
                    $upi_link = "upi://pay?pa=$merchant_vpa&pn=".urlencode($merchant_name)."&am=$total&cu=$currency";
                ?>
                <a href="<?php echo $upi_link; ?>" target="_blank">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($upi_link); ?>" alt="UPI QR Code">
                </a>
                <p><a href="<?php echo $upi_link; ?>" target="_blank">Click here to pay</a></p>
            </div>
        </div>

        <button class="checkout-btn" onclick="alert('Order placed! For UPI, complete payment on your app.')">Place Order</button>

    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>

</div>

<script>
const upiRadio = document.getElementById('upi');
const codRadio = document.getElementById('cod');
const upiSection = document.getElementById('upi-section');

upiRadio.addEventListener('change', () => {
    if(upiRadio.checked) {
        upiSection.style.display = 'block';
    }
});
codRadio.addEventListener('change', () => {
    if(codRadio.checked) {
        upiSection.style.display = 'none';
    }
});
</script>

</body>
</html>