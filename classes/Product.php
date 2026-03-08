<?php

// Include the database connection file
require_once "../config/database.php";

class Product {

    // Property to store database connection
    private $conn;

    // Constructor runs automatically when class is created
    public function __construct()
    {
        // Create database object
        $database = new Database();

        // Connect to database and store connection
        $this->conn = $database->connect();
    }

    // ===============================
    // Get all products from database
    // Used in: index.php
    // ===============================
    public function getAllProducts()
    {
        // SQL query to select all products
        $query = "SELECT * FROM products";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Execute query
        $stmt->execute();

        // Return statement object
        return $stmt;
    }

    // ======================================
    // Get a single product using its ID
    // Used in: product.php
    // ======================================
    public function getProductById($id)
    {
        // SQL query with placeholder
        $query = "SELECT * FROM products WHERE id = ?";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Execute with product ID
        $stmt->execute([$id]);

        // Return single product as associative array
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ======================================
    // Add a new product (Admin functionality)
    // ======================================
    public function addProduct($name, $price, $description, $image)
    {
        $query = "INSERT INTO products (name, price, description, image)
                  VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([$name, $price, $description, $image]);
    }

    // ======================================
    // Update product information
    // ======================================
    public function updateProduct($id, $name, $price, $description)
    {
        $query = "UPDATE products
                  SET name = ?, price = ?, description = ?
                  WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([$name, $price, $description, $id]);
    }

    // ======================================
    // Delete product from database
    // ======================================
    public function deleteProduct($id)
    {
        $query = "DELETE FROM products WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([$id]);
    }
}