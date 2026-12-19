<?php
require_once __DIR__ . '/../../../auth/auth.php';
require_once __DIR__ . '/../../../config/db_connector.php';
require_once __DIR__ . '/../../../models/ticketModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticketModel = new TicketModel($dbconnect);

    $success = $ticketModel->createTicket(
        trim($_POST['title'] ?? ''),
        trim($_POST['requestor_id'] ?? ''),
        trim($_POST['description'] ?? ''),
        trim($_POST['impact'] ?? ''),
        trim($_POST['status'] ?? ''),
        $_POST['extra_contact'],
    );

    $msg = $success
    ? 'Ticket created successfully.'
    : ($ticketModel->lastError ?? 'Failed to create ticket.');

    header('Location: ../tickets.php?msg=' . urlencode($msg));
    exit;
}
?>   