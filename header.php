<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Store</title>
    <link rel="stylesheet" href="/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <header class="site-header">
        <div class="header-left">

            <a href="/index.php" class="logo">


                <img src="/assets/Vector.svg" alt="">

            </a>
        </div>

        <nav class="header-nav">
            <a href="/index.php">Home</a>
            <a href="admindash.php">Admin</a>

            <?php if (!empty($_SESSION['user_id'])): ?>
                <span class="user-greet">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="/logout.php">Logout</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Register</a>
            <?php endif; ?>


            <a href="/cart.php" class="cart-link" id="cartLink">
                <i class="fa-solid fa-bag-shopping"></i>
                <span id="cartCount">0</span>
            </a>
        </nav>
    </header>

    <script>
        async function updateCartCount() {
            try {
                const response = await fetch('/cart_count.php');
                if (!response.ok) return;
                const data = await response.json();
                document.getElementById('cartCount').textContent = data.count || 0;
            } catch (err) {
                console.error("Cart count update failed", err);
            }
        }


        updateCartCount();
        setInterval(updateCartCount, 5000);


        window.addEventListener('cartUpdated', updateCartCount);
    </script>