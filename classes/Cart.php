<?php

class Cart {

    // Constructor starts session if not started
    public function __construct()
    {
        if(session_status() == PHP_SESSION_NONE){
            session_start();
        }

        // Create cart session if it doesn't exist
        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }
    }

    // ===============================
    // Add product to cart
    // ===============================
    public function addItem($product_id, $qty)
    {
        // If product already exists in cart increase quantity
        if(isset($_SESSION['cart'][$product_id])){
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            // Otherwise add product with quantity
            $_SESSION['cart'][$product_id] = $qty;
        }
    }

    // ===============================
    // Remove product from cart
    // ===============================
    public function removeItem($product_id)
    {
        if(isset($_SESSION['cart'][$product_id])){
            unset($_SESSION['cart'][$product_id]);
        }
    }

    // ===============================
    // Update product quantity
    // ===============================
    public function updateQuantity($product_id, $qty)
    {
        if(isset($_SESSION['cart'][$product_id])){
            $_SESSION['cart'][$product_id] = $qty;
        }
    }

    // ===============================
    // Get all items in cart
    // ===============================
    public function getCartItems()
    {
        return $_SESSION['cart'];
    }

    // ===============================
    // Clear cart after checkout
    // ===============================
    public function clearCart()
    {
        unset($_SESSION['cart']);
    }
}