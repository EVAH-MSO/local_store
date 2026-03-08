<?php
// Show errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Only allow logged in admin
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// Include Product class
require_once "../classes/Product.php";

// If form submitted
if(isset($_POST['save'])){

    // Get form values
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $_POST['image'];

    // Create product object
    $product = new Product();

    // Save product to database
    $product->addProduct($name,$price,$description,$image);

    $message = "Product added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
/* General body style */
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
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
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Form inputs */
input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* Buttons */
button {
    background: #3498db;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #2980b9;
}

/* Headings */
h1, h2 {
    color: #2c3e50;
}

/* Success message */
.success-msg {
    color: green;
    margin-bottom: 15px;
}
</style>

</head>
<body>

<div class="sidebar">
<h2>Admin Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="product_form.php">Add Product</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<div class="card">
<h1>Add Product</h1>

<?php
if(isset($message)){
    echo "<p class='success-msg'>{$message}</p>";
}
?>

<form method="POST">

<label>Product Name</label>
<input type="text" name="name" required>

<label>Price</label>
<input type="number" step="0.01" name="price" required>

<label>Description</label>
<textarea name="description" required></textarea>

<label>Image Filename</label>
<input type="text" name="image" placeholder="example.jpg">

<button type="submit" name="save">Save Product</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</div>

</body>
</html>