<?php
session_start();
require_once 'db.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admindash.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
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
            <a href="addproduct.php">Add product</a>
            <a href="adlogout.php">Logout</a>
        </nav>
    </header>

    <h2 class="page-title" style="text-align:center;">Admin Dashboard</h2>

    <div style="max-width:800px;margin:auto;">
        <table border="0" width="100%" cellspacing="0" cellpadding="12" style="border-collapse:collapse;text-align:left;">
            <tr style="border-bottom:1px solid #ccc;">
                <th>ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Image</th>
                <th>Action</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM products");
            while ($row = $result->fetch_assoc()) {
                echo "
        <tr style='border-bottom:1px solid #eee;'>
          <td>{$row['id']}</td>
          <td>{$row['name']}</td>
          <td>₹{$row['price']}</td>
          <td><img src='assets/{$row['image']}' style='width:50px;height:50px;object-fit:cover;'></td>
          <td><a href='admin_dashboard.php?delete={$row['id']}' style='color:red;text-decoration:none;'>🗑 Remove</a></td>
        </tr>";
            }
            ?>
        </table>
    </div>

</body>

</html>