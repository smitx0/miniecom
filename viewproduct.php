<?php include 'db.php';
include 'header.php'; ?>

<h2 style="text-align:center;">All Products</h2>
<div style="max-width:800px;margin:auto;">
    <table border="1" width="100%" cellpadding="10" cellspacing="0">
        <tr style="background:#f2f2f2;">
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Image</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM products");
        while ($row = $result->fetch_assoc()) {
            echo "
    <tr>
      <td>{$row['id']}</td>
      <td>{$row['name']}</td>
      <td>₹{$row['price']}</td>
      <td><img src='../assets/{$row['image']}' width='60'></td>
    </tr>
  ";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>