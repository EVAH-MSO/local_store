<?php
session_start();
require_once "../classes/Product.php";

// Include header (for simplicity, we'll skip external header)
echo "<!DOCTYPE html><html><head><title>Shopping Cart</title>";

?>

<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f6f8;
    padding: 20px;
}

/* Cart heading */
h2 {
    text-align: center;
    color: #2c3e50;
}

/* Cart table */
.cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.cart-table th, .cart-table td {
    border: 1px solid #ccc;
    padding: 12px;
    text-align: center;
}

.cart-table th {
    background: #3498db;
    color: white;
}

/* Table rows hover */
.cart-table tr:nth-child(even) {background: #f9f9f9;}
.cart-table tr:hover {background: #f1f1f1;}

/* Checkout button */
.checkout-btn {
    display: inline-block;
    background: #e74c3c;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
    text-align: center;
}

.checkout-btn:hover {
    background: #c0392b;
}
</style>

<?php
echo "</head><body>";
echo "<h2>Your Shopping Cart</h2>";

// Check if cart is empty
if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
    echo "<p style='text-align:center;'>Your cart is empty.</p>";
    echo "</body></html>";
    exit;
}

$productObj = new Product();
$products = $productObj->getAllProducts();
$total = 0;

echo "<table class='cart-table'>";
echo "<tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>";

while($row = $products->fetch(PDO::FETCH_ASSOC)){
    $pid = $row['id'];
    if(isset($_SESSION['cart'][$pid])){
        $qty = $_SESSION['cart'][$pid];
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;

        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>$".$row['price']."</td>";
        echo "<td>".$qty."</td>";
        echo "<td>$".$subtotal."</td>";
        echo "</tr>";
    }
}

echo "<tr><td colspan='3'><strong>Total</strong></td><td>$".$total."</td></tr>";
echo "</table>";

echo "<p style='text-align:center;'><a href='checkout.php' class='checkout-btn'>Proceed to Checkout</a></p>";

echo "</body></html>";
?>