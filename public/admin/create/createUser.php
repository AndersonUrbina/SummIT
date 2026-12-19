<?php
require_once __DIR__ . '/../../../auth/auth.php';
require_once __DIR__ . '/../../../config/db_connector.php';
require_once __DIR__ . '/../../../models/userModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel = new UserModel($dbconnect);

    $success = $userModel->createUser(
        trim($_POST['first_name'] ?? ''),
        trim($_POST['last_name'] ?? ''),
        trim($_POST['username'] ?? ''),
        $_POST['password'] ?? '',
        trim($_POST['email'] ?? ''),
        $_POST['role'] ?? 'user',
        $_POST['job_title_id'] ?? null
    );

    $msg = $success
    ? 'User created successfully.'
    : ($userModel->lastError ?? 'Failed to create user.');

    header('Location: ../users.php?msg=' . urlencode($msg));
    exit;
}
?>   