<?php
require_once __DIR__ . '/../auth/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (attemptLogin($dbconnect, $_POST['username'] ?? '', $_POST['password'] ?? '')) {
        // Redirect based on role
        if ($_SESSION['role'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: index.php');
        }
        exit;
    }
    $error = "Invalid username or password.";
}   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../static/CSS/main.css">
    <title>Login - Page</title>
</head>

<form method="POST">
    <label>Username: <input type="text" name="username" required></label>
    <label>Password: <input type="password" name="password" required></label>
    <button type="submit">Login</button>
    <?php if (isset($error)): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</form>
</html>