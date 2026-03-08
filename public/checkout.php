<?php
session_start();

// Include header (we'll do internal styling for simplicity)
echo "<!DOCTYPE html><html><head><title>Checkout</title>";

?>

<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f6f8;
    padding: 20px;
}

/* Page heading */
h2 {
    text-align: center;
    color: #2c3e50;
}

/* Checkout form card */
.checkout-form {
    max-width: 500px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Form labels */
.checkout-form label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: bold;
}

/* Input fields */
.checkout-form input, .checkout-form textarea {
    width: 100%;
    padding: 10px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing: border-box;
}

/* Button */
.checkout-form button {
    background: #3498db;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
    width: 100%;
    font-size: 1em;
}

.checkout-form button:hover {
    background: #2980b9;
}

/* Success / error messages */
.message {
    text-align: center;
    margin-top: 20px;
    font-weight: bold;
}

.success { color: green; }
.error { color: red; }
</style>

<?php
echo "</head><body>";

echo "<h2>Checkout</h2>";
?>

<form method="post" class="checkout-form">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Address:</label>
    <textarea name="address" required></textarea>

    <button type="submit" name="checkout">Place Order</button>
</form>

<?php
if(isset($_POST['checkout'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if(!empty($name) && !empty($email) && !empty($address)){

        // Connect to database
        $conn = new PDO("mysql:host=localhost;dbname=local_store","root","");

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (customer_name,email,address) VALUES (?,?,?)");
        $stmt->execute([$name,$email,$address]);

        // Clear cart
        unset($_SESSION['cart']);

        echo "<p class='message success'>Order placed successfully! Thank you, $name.</p>";

    } else {
        echo "<p class='message error'>Please fill in all fields.</p>";
    }
}

echo "</body></html>";
?>