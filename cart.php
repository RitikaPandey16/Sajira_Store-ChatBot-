<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:0;
}

.container{
    width:85%;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

h2{
    margin-bottom:30px;
}

.item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 0;
    border-bottom:1px solid #eee;
    transition:0.3s;
}

.item:hover{
    background:#fafafa;
}

.item-left{
    display:flex;
    align-items:center;
}

.item img{
    width:120px;
    height:150px;
    object-fit:cover;
    border-radius:8px;
    margin-right:20px;
}

.item-details h3{
    margin:0;
    font-size:18px;
}

.item-details p{
    margin:6px 0;
    color:#555;
    font-size:15px;
}

.price{
    font-weight:bold;
    font-size:18px;
    color:#000;
}

.remove-btn{
    padding:7px 14px;
    background:#e53935;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.remove-btn:hover{
    background:#c62828;
}

.total-box{
    margin-top:30px;
    text-align:right;
    font-size:20px;
    font-weight:bold;
}

.checkout-btn{
    margin-top:15px;
    padding:10px 20px;
    background:black;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.checkout-btn:hover{
    background:#333;
}

.empty{
    text-align:center;
    padding:40px 0;
    color:#777;
    font-size:18px;
}
</style>

</head>
<body>

<div class="container">

<h2>Your Shopping Cart</h2>

<?php if(count($_SESSION['cart']) > 0): ?>

<?php foreach($_SESSION['cart'] as $index => $item):
    $total += $item['price'];
?>

<div class="item">

    <div class="item-left">
        <img src="<?php echo $item['image']; ?>">
        <div class="item-details">
            <h3><?php echo $item['name']; ?></h3>
            Size: <?php echo $item['size']; ?>
            <p class="price">₹<?php echo $item['price']; ?></p>
        </div>
    </div>

    <form action="remove_from_cart.php" method="GET">
        <input type="hidden" name="index" value="<?php echo $index; ?>">
        <button class="remove-btn">Remove</button>
    </form>

</div>

<?php endforeach; ?>

<div class="total-box">
    Total: ₹<?php echo $total; ?>
    <br><br>

    <form action="checkout.php" method="POST">
        <button type="submit" class="checkout-btn">
            Proceed to Checkout
        </button>
    </form>
</div>

<?php else: ?>

<div class="empty">
    Your cart is empty.
</div>

<?php endif; ?>

</div>

</body>
</html>