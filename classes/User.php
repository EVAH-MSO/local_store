<?php

require_once "../config/database.php";

class User {

    // Database connection property
    private $conn;

    // Constructor connects to database
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // ======================================
    // Get user by username
    // Used during login
    // ======================================
    public function getUserByUsername($username)
    {
        $query = "SELECT * FROM users WHERE username = ?";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ======================================
    // Login function
    // ======================================
    public function login($username, $password)
    {
        // Get user from database
        $user = $this->getUserByUsername($username);

        // Verify password using password_verify
        if($user && password_verify($password, $user['password'])){

            // Start session
            session_start();

            // Store user information in session
            $_SESSION['admin'] = $user['username'];

            return true;
        }

        return false;
    }

    // ======================================
    // Logout function
    // ======================================
    public function logout()
    {
        session_start();
        session_destroy();
    }
}