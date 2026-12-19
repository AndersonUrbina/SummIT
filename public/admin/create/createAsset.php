<?php
require_once __DIR__ . '/../../../auth/auth.php';
require_once __DIR__ . '/../../../config/db_connector.php';
require_once __DIR__ . '/../../../models/assetModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticketModel = new assetModel($dbconnect);

    $success = $ticketModel->createAsset(
        trim($_POST['asset_name'] ?? ''),
        trim($_POST['name_tag'] ?? ''),
        trim($_POST['manufacturer_id'] ??''),
        trim($_POST['asset_model'] ?? ''),
        trim($_POST['assigned_to_user_id'] ?? ''),
        trim($_POST['status'] ?? '')
    );

    $msg = $success
    ? 'Asset created successfully.'
    : ($ticketModel->lastError ?? 'Failed to create asset.');

    header('Location: ../assets.php?msg=' . urlencode($msg));
    exit;
}
?>   