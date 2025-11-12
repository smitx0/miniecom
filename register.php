<?php
// register.php
require_once 'db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$name) $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $password_confirm) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        // Hash the password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Prepared statement to avoid SQL injection
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hash);

        if ($stmt->execute()) {
            // Auto-login after registration (optional)
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $name;
            header("Location: index.php");
            exit;
        } else {
            if ($conn->errno === 1062) { // duplicate entry
                $errors[] = "Email already registered.";
            } else {
                $errors[] = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<?php include 'header.php'; ?>

<div style="max-width:480px;margin:30px auto;">
    <h2 style="text-align:center;" class="page-title">Create an account</h2>

    <?php if (!empty($errors)): ?>
        <div style="color:red;margin-bottom:12px;">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="register.php" style="display:flex;flex-direction:column;gap:20px;">
        <input type="text" name="name" placeholder="Full name" required class="search-bar">
        <input type="email" name="email" placeholder="Email address" required class="search-bar">
        <input type="password" name="password" placeholder="Password (min 6 chars)" required class="search-bar">
        <input type="password" name="password_confirm" placeholder="Confirm password" required class="search-bar" class="search-bar">
        <button type="submit" class="add-to-cart">Register</button>
    </form>

    <p style="text-align:center;margin-top:12px;">Already have an account? <a href="login.php">Login</a></p>
</div>

<?php include 'footer.php'; ?>