<?php
// login.php
require_once 'db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email.";
    if ($password === '') $errors[] = "Please enter your password.";

    if (empty($errors)) {
        // Prepared statement
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Correct login
                session_regenerate_id(true); // prevent session fixation
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // optional redirect back to page user wanted
                $redirect = $_GET['redirect'] ?? 'index.php';
                header("Location: " . $redirect);
                exit;
            } else {
                $errors[] = "Email or password is incorrect.";
            }
        } else {
            $errors[] = "Email or password is incorrect.";
        }
    }
}
?>

<?php include 'header.php'; ?>

<div style="max-width:420px;margin:30px auto;">
    <h2 style="text-align:center;" class="page-title">Login</h2>

    <?php if (!empty($errors)): ?>
        <div style="color:red;margin-bottom:12px;">
            <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php<?php if (!empty($_GET['redirect'])) echo '?redirect=' . urlencode($_GET['redirect']); ?>" style="display:flex;flex-direction:column;gap:20px;">
        <input type="email" name="email" placeholder="Email address" required class="search-bar">
        <input type="password" name="password" placeholder="Password" required class="search-bar">
        <button type="submit" class="add-to-cart">Login</button>
    </form>

    <p style="text-align:center;margin-top:12px;">Don't have an account? <a href="register.php">Register</a></p>
</div>

<?php include 'footer.php'; ?>