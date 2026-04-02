<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sajira Shopping</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f8f9fa;
}

/* Navbar */
nav{
    background:#111;
    padding:15px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

nav h2{
    color:#fff;
}

nav ul{
    list-style:none;
    display:flex;
}

nav ul li{
    margin-left:25px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

nav ul li a:hover{
    color:#f39c12;
}

/* Hero Section */
.hero{
    height:85vh;
    background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('https://images.unsplash.com/photo-1607083206869-4c7672e72a8a');
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    text-align:center;
    padding:20px;
}

.hero h1{
    font-size:50px;
}

.hero p{
    margin-top:15px;
    font-size:18px;
}

.hero button{
    margin-top:25px;
    padding:12px 30px;
    border:none;
    background:#f39c12;
    color:white;
    font-size:16px;
    cursor:pointer;
    border-radius:5px;
    transition:0.3s;
}

.hero button:hover{
    background:#d35400;
}

/* Products Section */
.products{
    padding:60px 80px;
    text-align:center;
}

.products h2{
    margin-bottom:40px;
}

.product-container{
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
}

.product{
    background:white;
    width:30%;
    padding:20px;
    margin-bottom:30px;
    border-radius:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.product img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:5px;
}

.product h3{
    margin:15px 0 10px;
}

.product p{
    color:#777;
}

.product:hover{
    transform:translateY(-5px);
}

/* Footer */
footer{
    background:#111;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:40px;
}

/* CHATBOT FLOATING BUTTON */
.chatbot-btn{
    position:fixed;
    bottom:30px;
    right:30px;
    width:65px;
    height:65px;
    background:linear-gradient(45deg,#ff6a00,#ffb347);
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    cursor:pointer;
    box-shadow:0 5px 20px rgba(255,106,0,0.5);
    transition:0.3s;
    text-decoration:none;
    z-index:9999;
    animation:pulse 2s infinite;
}

.chatbot-btn:hover{
    background:black;
    transform:scale(1.1);
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}

.chatbot-btn svg{
    width:30px;
    height:30px;
    fill:white;
}

/* Chatbot Tooltip */
.chatbot-tooltip{
    position:fixed;
    bottom:38px;
    right:105px;
    background:black;
    color:white;
    padding:8px 15px;
    border-radius:20px;
    font-size:13px;
    font-weight:500;
    white-space:nowrap;
    z-index:9999;
    animation:fadeInOut 3s ease-in-out infinite;
}

.chatbot-tooltip::after{
    content:'';
    position:absolute;
    right:-8px;
    top:50%;
    transform:translateY(-50%);
    border:5px solid transparent;
    border-left-color:black;
}

/* Pulse Animation */
@keyframes pulse{
    0%{
        box-shadow:0 0 0 0 rgba(255,106,0,0.5);
    }
    70%{
        box-shadow:0 0 0 15px rgba(255,106,0,0);
    }
    100%{
        box-shadow:0 0 0 0 rgba(255,106,0,0);
    }
}

/* Tooltip fade */
@keyframes fadeInOut{
    0%{ opacity:0; }
    20%{ opacity:1; }
    80%{ opacity:1; }
    100%{ opacity:0; }
}

/* Responsive */
@media(max-width:768px){
    .product{
        width:100%;
    }
    nav{
        flex-direction:column;
    }
    .chatbot-tooltip{
        display:none;
    }
}
</style>
</head>

<body>

<!-- Navbar -->
<nav>
    <h2>Sajira Shop</h2>
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="chatbot.php">💬 Chatbot</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div>
        <h1>Discover Your Style</h1>
        <p>Shop the latest trends and customize your perfect look.</p>
    </div>
</section>

<!-- Products Section -->
<section class="products" id="products">
    <h2>Featured Products</h2>
    <div class="product-container">

        <div class="product">
            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30" alt="Stylish Watch">
            <h3>Stylish Watch</h3>
            <p>Premium quality watch for everyday elegance.</p>
        </div>

        <div class="product">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff" alt="Trendy Shoes">
            <h3>Trendy Shoes</h3>
            <p>Comfort meets style with our latest collection.</p>
        </div>

        <div class="product">
            <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f" alt="Fashion Outfit">
            <h3>Fashion Outfit</h3>
            <p>Upgrade your wardrobe with modern designs.</p>
        </div>

    </div>
</section>

<!-- Footer -->
<footer>
    © <?php echo date("Y"); ?> Sajira Shopping | All Rights Reserved
</footer>

<!-- CHATBOT TOOLTIP -->
<div class="chatbot-tooltip">💬 Chat with us!</div>

<!-- CHATBOT FLOATING BUTTON -->
<a href="chatbot.php" class="chatbot-btn">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.832-1.438A9.96 9.96 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.96 7.96 0 0 1-4.065-1.112l-.291-.174-3.007.894.894-3.007-.174-.291A7.96 7.96 0 0 1 4 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8zm4.5-5.5c-.247-.124-1.462-.721-1.69-.803-.227-.083-.392-.124-.557.124-.165.247-.64.803-.784.968-.144.165-.289.186-.536.062-.247-.124-1.044-.385-1.988-1.23-.734-.657-1.23-1.468-1.374-1.716-.144-.247-.015-.381.108-.504.111-.111.247-.289.371-.433.124-.144.165-.247.247-.412.083-.165.041-.309-.021-.433-.062-.124-.557-1.344-.763-1.84-.201-.483-.406-.417-.557-.425l-.474-.008c-.165 0-.433.062-.66.309-.227.247-.865.845-.865 2.063s.885 2.392 1.009 2.557c.124.165 1.74 2.657 4.217 3.727.589.254 1.049.406 1.407.52.591.188 1.129.161 1.554.098.474-.071 1.462-.598 1.668-1.175.206-.577.206-1.072.144-1.175-.062-.103-.227-.165-.474-.289z"/>
    </svg>
</a>

</body>
</html>