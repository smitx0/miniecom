<?php
require_once 'db.php';
session_start();
include 'header.php';

if (empty($_SESSION['user_id'])) {
    echo "<p style='text-align:center;'>You must <a href='login.php?redirect=cart.php'>login</a> to view your cart.</p>";
    include 'footer.php';
    exit;
}

$user_id = $_SESSION['user_id'];

// Add product to cart
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];

    // Check if product already exists in cart
    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND product_id=?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // Update quantity
        $row = $res->fetch_assoc();
        $newQty = $row['quantity'] + 1;
        $upd = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
        $upd->bind_param("ii", $newQty, $row['id']);
        $upd->execute();
    } else {
        // Insert new product
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
    }

    header("Location: cart.php");
    exit;
}

// Remove product
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    $del = $conn->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
    $del->bind_param("ii", $user_id, $product_id);
    $del->execute();
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$sql = "SELECT cart.product_id, cart.quantity, products.name, products.price, products.image 
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2 style='text-align:center;'>Your Cart</h2>";

if ($result->num_rows === 0) {
    echo "<p style='text-align:center;'>Your cart is empty.</p>";
} else {
    $total = 0;
    echo "<div style='max-width:700px;margin:30px auto;'>";

    while ($row = $result->fetch_assoc()) {
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
        echo "
        <div style='display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #eee;padding:10px 0;'>
          <div style='display:flex;align-items:center;gap:10px;'>
            <img src='assets/{$row['image']}' alt='{$row['name']}' style='width:60px;height:60px;object-fit:contain;'>
            <div>
              <strong>{$row['name']}</strong><br>
              ₹{$row['price']} × {$row['quantity']}
            </div>
          </div>
          <div>
            <a href='cart.php?remove={$row['product_id']}' style='color:red;text-decoration:none;'>Remove</a>
          </div>
        </div>";
    }

    echo "<h3 style='text-align:right;margin-top:20px;'>Total: ₹{$total}</h3>";
    echo "<div style='text-align:right;'><a href='checkout.php' class='add-to-cart'>Proceed to Checkout</a></div>";
    echo "</div>";
}
?>

<!-- ✅ JavaScript block placed correctly outside PHP -->
<script>
    function updateCartInstantly() {
        // Trigger the custom event caught by the header to refresh the cart count
        window.dispatchEvent(new Event('cartUpdated'));
    }

    // Run once when the cart page loads or after any cart change
    updateCartInstantly();
</script>

<?php include 'footer.php'; ?>