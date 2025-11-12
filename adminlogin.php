<?php
session_start();
require_once 'db.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admindash.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check admin
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (hash('sha256', $password) === $row['password']) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_user'] = $row['username'];
            header("Location: admindash.php");
            exit;
        } else {
            $error = "❌ Invalid password.";
        }
    } else {
        $error = "❌ No admin found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <h2 class="page-title" style="text-align:center;">Admin Login</h2>

    <form method="POST" style="max-width:400px;margin:auto;">
        <input type="text" name="username" placeholder="Username" required class="search-bar">
        <input type="password" name="password" placeholder="Password" required class="search-bar">
        <button type="submit" name="login" class="add-to-cart">Login</button>
        <?php if (isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
    </form>

</body>

</html>