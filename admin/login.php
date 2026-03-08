<?php
// Show errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session to store login state
session_start();

// Include User class
require_once "../classes/User.php";

// If login button was pressed
if(isset($_POST['login'])){

    // Get form values
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Create user object
    $user = new User();

    // Try to login
    if($user->login($username,$password)){
        // If successful redirect to dashboard
        header("Location: dashboard.php");
        exit;
    }else{
        // If login fails show error
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg,#3498db,#2ecc71);
            height: 100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
            color:#2c3e50;
        }

        .login-card label {
            display:block;
            margin-top:15px;
            margin-bottom:5px;
            font-weight:bold;
            text-align:left;
        }

        .login-card input {
            width: 100%;
            padding:10px;
            border:1px solid #ccc;
            border-radius:5px;
            box-sizing:border-box;
        }

        .login-card button {
            margin-top:20px;
            padding:12px 20px;
            width:100%;
            background:#3498db;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:1em;
            transition:0.3s;
        }

        .login-card button:hover {
            background:#2980b9;
        }

        .error-msg {
            color:red;
            font-weight:bold;
            margin-top:15px;
        }

    </style>
</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>

    <?php
    // Show error message if login fails
    if(isset($error)){
        echo "<div class='error-msg'>$error</div>";
    }
    ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>