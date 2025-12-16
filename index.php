<?php 
include 'config.php';
include 'header.php'; ?>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Welcome to E-Shop</h1>
    <p>Buy quality products at the best prices – fast, simple, and secure.</p>
    <a href="products.php" class="btn-primary">Shop Now</a>
</section>

<!-- FEATURES -->
<section class="features">
    <h2>Why Choose Us?</h2>

    <div class="features-grid">
        <div class="feature-card">
            <h3>🚚 Fast Delivery</h3>
            <p>Quick and safe delivery to your doorstep.</p>
        </div>

        <div class="feature-card">
            <h3>💳 Secure Payment</h3>
            <p>Your payments are protected and trusted.</p>
        </div>

        <div class="feature-card">
            <h3>⭐ Quality Products</h3>
            <p>Only the best quality products for you.</p>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="cta">
    <h2>Ready to Start Shopping?</h2>
    <p>Create an account or login to continue.</p>

    <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn-primary">Register</a>
        <a href="login.php" class="btn-secondary">Login</a>
    <?php else: ?>
        <a href="products.php" class="btn-primary">Go to Products</a>
    <?php endif; ?>
</section>
<!-- PRODUCTS LISTING -->
<section class="products-section">
    <h2>Our Products</h2>

    <div class="products-grid">
        <?php
        // Fetch products from database
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
        ?>
            <div class="product-card">
                <img src="images/<?= $row['image'] ?? 'default.png' ?>" alt="<?= $row['name'] ?>" class="product-img">
                <h3><?= $row['name'] ?></h3>
                <p><?= $row['description'] ?></p>
                <p class="price">$<?= $row['price'] ?></p>

                <!-- Add to Cart Form -->
                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <input type="submit" name="add_to_cart" value="Add to Cart" class="btn-primary">
                    <?php else: ?>
                        <a href="login.php" class="btn-primary">Login to Add</a>
                    <?php endif; ?>
                </form>
            </div>
        <?php
            }
        } else {
            echo "<p>No products available at the moment.</p>";
        }
        ?>
    </div>
</section>

<?php include 'footer.php'; ?>
