<?php
session_start();
require_once 'db.php';
include 'header.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}
?>

<h2 style="text-align:center;" class="page-title">Add Product</h2>

<form method="POST" enctype="multipart/form-data" style="max-width:500px;margin:auto;">
    <input type="text" name="name" placeholder="Product Name" required class="search-bar">

    <textarea name="description" placeholder="Description" class="search-bar" rows="3"></textarea>

    <input type="number" step="0.01" name="price" placeholder="Price" required class="search-bar">

    <div class="file-upload-wrapper">
        <label for="file-upload" class="custom-file-upload">Upload Image</label>
        <input id="file-upload" type="file" name="image" accept="image/*" required>
        <span id="file-chosen">No file chosen</span>
    </div>

    <button name="submit" class="add-to-cart">Add Product</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    $img = $_FILES['image']['name'];
    $target_dir = "assets/" . basename($img);

    // Upload image and insert record
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir)) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $desc, $price, $img);
        $stmt->execute();
        echo "<p style='text-align:center;color:green;'>✅ Product added successfully!</p>";
    } else {
        echo "<p style='text-align:center;color:red;'>❌ Failed to upload image.</p>";
    }
}
?>

<!-- ✅ JS to display chosen file name -->
<script>
    const fileUpload = document.getElementById("file-upload");
    const fileChosen = document.getElementById("file-chosen");

    fileUpload.addEventListener("change", function() {
        fileChosen.textContent = this.files.length > 0 ? this.files[0].name : "No file chosen";
    });
</script>

<?php include 'footer.php'; ?>