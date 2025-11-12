<?php
session_start();
require_once 'db.php';

// Require login before checkout
if (empty($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

include 'header.php';

$user_id = $_SESSION['user_id'];

// Fetch all cart items for the logged-in user
$sql = "SELECT cart.product_id, cart.quantity, products.name, products.price 
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if cart is empty
if ($result->num_rows === 0) {
    echo "<p style='text-align:center;'>Your cart is empty. <a href='index.php'>Shop now</a></p>";
    include 'footer.php';
    exit;
}

// Display checkout summary
echo "<h2 style='text-align:center;'>Checkout Summary</h2>";
echo "<div style='max-width:700px;margin:0 auto;'>";

$total = 0;
while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    echo "<div style='border-bottom:1px solid #eee;padding:8px 0;'>
            <strong>{$row['name']}</strong> × {$row['quantity']} — ₹{$subtotal}
          </div>";
}

echo "<h3 style='text-align:right;'>Total: ₹{$total}</h3>";
echo "<p style='text-align:center;color:green;'>Thank you, <strong>" . htmlspecialchars($_SESSION['user_name']) . "</strong>! Your order has been placed successfully (simulation).</p>";
echo "<p style='text-align:center;'><a href='index.php' class='add-to-cart'>Continue Shopping</a></p>";
echo "</div>";

// Clear the user's cart after checkout
$del = $conn->prepare("DELETE FROM cart WHERE user_id=?");
$del->bind_param("i", $user_id);
$del->execute();
?>

<!-- ✅ Trigger cart count update after checkout -->
<script>
    window.dispatchEvent(new Event('cartUpdated'));
</script>

<?php include 'footer.php'; ?>