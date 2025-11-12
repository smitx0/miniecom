<?php
include 'db.php';
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Store</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.cdnfonts.com/css/nimbus-sans-l" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" defer></script>
</head>

<body>

    <h1 class="page-title">Shop Electronics</h1>

    <div class="product-grid">
        <?php
        $result = $conn->query("SELECT * FROM products");
        while ($row = $result->fetch_assoc()) {
            echo "
        <div class='product-card'>
            <div class='image-wrapper'>
                <img src='assets/{$row['image']}' alt='{$row['name']}'>
            </div>
            <div class='product-info'>
                <h3 class='product-name'>{$row['name']}</h3>
                <p class='product-category'>Electronics</p>
                <p class='product-price'>₹ {$row['price']}</p>
                <button class='add-to-cart' onclick='addToCart({$row['id']}, this)'>
                    <i class=\"fa-solid fa-cart-plus\"></i> Add to Cart
                </button>
            </div>
        </div>
        ";
        }
        ?>
    </div>


    <script>
        async function addToCart(productId, button) {
            try {
                const response = await fetch(`cart_action.php?action=add&product_id=${productId}`);
                const data = await response.json();

                if (data.success) {
                    // Instantly update cart icon
                    window.dispatchEvent(new Event('cartUpdated'));

                    // Temporary button feedback
                    button.innerHTML = "✔ Added";
                    button.disabled = true;
                    button.style.background = "#28a745";
                    setTimeout(() => {
                        button.innerHTML = '<i class="fa-solid fa-cart-plus"></i> Add to Cart';
                        button.disabled = false;
                        button.style.background = "";
                    }, 1500);
                } else if (data.error === 'not_logged_in') {
                    window.location.href = 'login.php';
                }
            } catch (error) {
                console.error("Error adding to cart:", error);
            }
        }
    </script>

</body>

</html>