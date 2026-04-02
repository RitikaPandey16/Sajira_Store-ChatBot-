<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

Welcome, <?php echo $_SESSION['user_name']; ?> |
<a href="logout.php">Logout</a>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sajira - Home</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        .navbar {
            background: black;
            padding: 15px;
            text-align: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin: 15px;
            font-size: 18px;
            transition: 0.3s;
        }

        .navbar a:hover {
            color: orange;
        }

        /* Hero Section */
        .hero {
            position: relative;
            background: url('https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=1350&q=80') no-repeat center;
            background-size: cover;
            height: 450px;
            color: white;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.4); /* gradient overlay */
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 50px;
            margin: 0;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
        }

        .btn {
            padding: 12px 25px;
            background: orange;
            color: white;
            text-decoration: none;
            font-size: 18px;
            border-radius: 25px;
            display: inline-block;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #ff9933;
        }

        /* Sections */
        .section {
            padding: 50px 20px;
            text-align: center;
        }

        /* Categories */
        .categories {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            width: 200px;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 200px;
            border-radius: 10px;
            object-fit: cover;
        }

        /* Products */
        .products {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product {
            width: 220px;
            margin: 20px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .product img {
            width: 100%;
            height: 250px;
            border-radius: 10px;
            object-fit: cover;
        }

        .product button {
            padding: 10px 20px;
            background: orange;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .product button:hover {
            background: #ff9933;
        }

        /* Footer */
        .footer {
            background: black;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
    <a href="shop.php">Shop</a>
</div>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-content">
        <h1>New Fashion Collection 2026</h1>
    </div>
</div>

<!-- Categories -->
<div class="section">
    <h2>Shop By Category</h2>
    <div class="categories">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=400&q=80" alt="Women Fashion">
            <h3>Women</h3>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=400&q=80" alt="Men Fashion">
            <h3>Men</h3>
        </div>
        <div class="card">
            <!-- Working kids image -->
            <img src="https://images.pexels.com/photos/29822084/pexels-photo-29822084.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Kids Fashion">
            <h3>Kids</h3>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="section">
    <h2>Featured Products</h2>
    <div class="products">
        <div class="product">
            <img src="https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=400&q=80" alt="Floral Dress">
            <h4>Floral Dress</h4>
            <p>₹1499</p>
            <button>Add to Cart</button>
        </div>
        <div class="product">
            <img src="https://images.unsplash.com/photo-1552374196-c4e7ffc6e126?auto=format&fit=crop&w=400&q=80" alt="Casual Shirt">
            <h4>Casual Shirt</h4>
            <p>₹999</p>
            <button>Add to Cart</button>
        </div>
        <div class="product">
            <img src="https://images.pexels.com/photos/8548511/pexels-photo-8548511.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Denim Jacket">
            <h4>Denim Jacket</h4>
            <p>₹1999</p>
            <button>Add to Cart</button>
        </div>
    </div>
</div>

<!-- Offers -->
<div class="section" style="background:#f2f2f2;">
    <h2>Special Offers</h2>
    <p>🔥 Flat 50% Off On Selected Items</p>
    <p>🚚 Free Shipping Above ₹999</p>
</div>

<!-- Footer -->
<div class="footer">
    <p>© 2026 Sajira Clothing Store | All Rights Reserved</p>
</div>

</body>
</html>