<?php
session_start(); 
require_once "../classes/Product.php"; 
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>MyStore - Online Store</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* General Styles */
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f6f8;
}

/* Navbar */
.navbar {
    display:flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: #2c3e50;
    color: white;
}
.navbar .logo {
    font-size: 1.5em;
    font-weight: bold;
}
.navbar .nav-links {
    list-style:none;
    display:flex;
    gap:20px;
}
.navbar .nav-links li a {
    color:white;
    text-decoration:none;
    font-weight: 500;
}
.navbar .nav-links li a:hover { color: #3498db; }

/* Hero Section */
.hero {
    background-image: url('../assets/images/hero-bg.jpg');
    background-size: cover;
    background-position: center;
    text-align: center;
    color: white;
    padding: 80px 20px;
    position: relative;
}
.hero::after {
    content: "";
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background: rgba(255,255,255,0.7); /* light overlay to make text visible */
}
.hero-text {
    position: relative;
    z-index: 1;
    color: black; /* text is now black on light overlay */
}
.hero h1 { font-size:3em; margin-bottom:10px; }
.hero p { font-size:1.2em; margin-bottom:20px; }
.hero .btn {
    background:#3498db;
    color:white;
    padding:10px 20px;
    border-radius:5px;
    text-decoration:none;
    display:inline-block;
    margin:5px 5px 0 0; /* space between buttons */
}
.hero .btn:hover { background:#2980b9; }

/* Product Grid */
.product-grid {
    display:grid;
    grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
    padding:40px;
}
.product-card {
    background:white;
    border-radius:8px;
    padding:20px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.product-card:hover { transform: translateY(-5px); }
.product-card img {
    width:100%;
    height:200px;
    object-fit: cover;
    border-radius:5px;
    margin-bottom:15px;
}
.product-card h3 { color:#2c3e50; margin-bottom:10px; }
.product-card .price { font-weight:bold; color:#e74c3c; margin-bottom:10px; }
.product-card .description { font-size:0.9em; color:#7f8c8d; margin-bottom:15px; }
.product-card form {
    display:flex;
    justify-content:center;
    flex-wrap: wrap;
    gap:10px; /* add space between qty and buttons */
    margin-bottom:10px;
}
.product-card button, .details-btn {
    background:#3498db;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:5px;
    cursor:pointer;
    margin:0;
    text-decoration:none;
    min-width: 100px;
}
.product-card button:hover, .details-btn:hover { background:#2980b9; }

/* Footer */
footer {
    background:#2c3e50;
    color:white;
    text-align:center;
    padding:20px;
}
footer a { color:white; margin:0 5px; }
footer a:hover { color:#3498db; }

/* Responsive */
@media(max-width:600px){
    .hero h1 { font-size:2em; }
    .hero p { font-size:1em; }
    .navbar { flex-direction: column; gap:10px; }
    .product-card form { flex-direction: column; gap:5px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="logo">MyStore</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="cart.php"><i class="fa fa-shopping-cart"></i> Cart</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-text">
        <h1>Welcome to Our Online Store</h1>
        <p>Browse amazing products and add them to your cart!</p>
        <a href="#products" class="btn">Shop Now</a>
    </div>
</section>

<!-- Product Grid -->
<section class="product-grid" id="products">
<?php
$productObj = new Product();
$products = $productObj->getAllProducts();

while($row = $products->fetch(PDO::FETCH_ASSOC)){
?>
    <div class="product-card">
        <img src="../assets/images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" loading="lazy">
        <h3><?php echo $row['name']; ?></h3>
        <p class="price">$<?php echo $row['price']; ?></p>
        <p class="description"><?php echo substr($row['description'],0,60); ?>...</p>

        <form method="post" action="../public/cart.php">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            Qty: <input type="number" name="qty" value="1" min="1">
            <button type="submit" name="add_to_cart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
            <a href="product.php?id=<?php echo $row['id']; ?>" class="details-btn">View Details</a>
        </form>
    </div>
<?php } ?>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2026 MyStore | Follow us:
        <a href="#"><i class="fa-brands fa-facebook"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
    </p>
</footer>

</body>
</html>