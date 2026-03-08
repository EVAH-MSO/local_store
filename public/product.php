<?php
// Start session to manage cart
session_start();

// Include Product class to fetch product data
require_once "../classes/Product.php";

// Include header for navigation
include "../includes/header.php";

// Check if product ID is provided in URL
if(!isset($_GET['id'])) {
    echo "<p>Product not found.</p>";
    include "../includes/footer.php";
    exit;
}

// Create Product object
$productObj = new Product();

// Fetch product details by ID
$product = $productObj->getProductById($_GET['id']);

// If product not found
if(!$product){
    echo "<p>Product not found.</p>";
    include "../includes/footer.php";
    exit;
}
?>

<!-- Product Details Section -->
<section class="product-details">

    <!-- Product Image -->
    <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">

    <!-- Product Info -->
    <div class="product-info">
        <h2><?php echo $product['name']; ?></h2>
        <p class="price">$<?php echo $product['price']; ?></p>
        <p class="description"><?php echo $product['description']; ?></p>

        <!-- Add to Cart Form -->
        <form method="post" action="cart.php">
            <!-- Hidden input for product ID -->
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

            <!-- Quantity input -->
            Quantity: <input type="number" name="qty" value="1" min="1" style="width:50px;">

            <!-- Submit button -->
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>

        <!-- Back to Home link -->
        <p><a href="index.php">← Back to Products</a></p>
    </div>
</section>

<?php
// Include footer for consistent layout
include "../includes/footer.php";
?>