<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>E-commerce App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <div>
        <a href="index.php">E-Shop</a>
    </div>
    <div>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
