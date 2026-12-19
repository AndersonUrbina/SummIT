<?php
// auth.php — put in config/ or a dedicated /auth/ folder
session_start();
require_once __DIR__ . '/../config/db_connector.php';
require_once __DIR__ . '/../models/userModel.php';

$userModel = new UserModel($dbconnect);

// Check if user is logged in
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

// Redirect user to login.php if not logged in
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /System_Analysis/SummIT/public/login.php');
        exit;
    }
}


 // Attempt login. Returns true on success, false on failure.
function attemptLogin($dbconnect, string $username, string $password): bool {
    $userModel = new userModel($dbconnect);
    $user = $userModel->authenticate($username);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        return true;
    }
    return false;
}


 // Log out and destroy session
function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }
    session_destroy();
}
?>   