<?php
session_start();

// Only allow logged-in admin
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// Connect to DB
$conn = new PDO("mysql:host=localhost;dbname=local_store","root","");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
/* General body */
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: #f0f2f5;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #2c3e50;
    height: 100vh;
    padding: 20px;
    color: white;
    float: left;
}

/* Sidebar title */
.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

/* Sidebar links */
.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #34495e;
}

/* Main content */
.main {
    margin-left: 240px;
    padding: 30px;
}

/* Card style */
.card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Headings */
h1,h3 {
    color: #2c3e50;
}

/* Dashboard cards */
.dashboard-cards {
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:20px;
}

.card-box {
    flex:1;
    min-width:200px;
    padding:20px;
    border-radius:8px;
    color:white;
    text-align:center;
    font-size:1.2em;
}

.products { background:#3498db; }
.orders { background:#e67e22; }
.pending { background:#f39c12; }
.delivered { background:#2ecc71; }

/* Quick buttons */
.quick-btns a {
    display:inline-block;
    margin-right:10px;
    padding:10px 20px;
    background:#3498db;
    color:white;
    text-decoration:none;
    border-radius:5px;
    transition:0.3s;
}
.quick-btns a:hover { background:#2980b9; }

</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>Admin Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="product_form.php">Add Product</a>
<a href="orders.php">View Orders</a>
<a href="../public/index.php">View Store</a>
<a href="logout.php">Logout</a>
</div>

<!-- Main Content -->
<div class="main">
<div class="card">
<h1>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h1>
<p>Here’s your store overview:</p>
<hr>

<?php
// Fetch statistics
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch(PDO::FETCH_ASSOC)['total'];
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch(PDO::FETCH_ASSOC)['total'];
$pendingOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Pending'")->fetch(PDO::FETCH_ASSOC)['total'];
$deliveredOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Delivered'")->fetch(PDO::FETCH_ASSOC)['total'];
?>

<div class="dashboard-cards">
    <div class="card-box products">
        <h2><?php echo $totalProducts; ?></h2>
        <p>Total Products</p>
    </div>

    <div class="card-box orders">
        <h2><?php echo $totalOrders; ?></h2>
        <p>Total Orders</p>
    </div>

    <div class="card-box pending">
        <h2><?php echo $pendingOrders; ?></h2>
        <p>Pending Orders</p>
    </div>

    <div class="card-box delivered">
        <h2><?php echo $deliveredOrders; ?></h2>
        <p>Delivered Orders</p>
    </div>
</div>

<!-- Quick Action Buttons -->
<div class="quick-btns" style="margin-top:20px;">
    <a href="product_form.php">Add New Product</a>
    <a href="orders.php">View Orders</a>
</div>

</div>
</div>

</body>
</html>