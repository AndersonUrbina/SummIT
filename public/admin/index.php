<!-- Require database connector -->
<?php
require_once __DIR__ . '/../../config/db_connector.php';
?>

<!-- Require models -->
<?php
require_once __DIR__ . '/../../models/ticketModel.php';
require_once __DIR__ . '/../../models/userModel.php';
require_once __DIR__ . '/../../models/assetModel.php'
?>

<?php
// User auth.php and require login to access page
require_once __DIR__ . "/../../auth/auth.php";
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../static/CSS/main.css">
    <title>Admin Dashboard</title>
</head>
<body>

<!-- Sidebar -->
<?php
require_once __DIR__ . '/../../includes/adminSidebar.php';   
?>
<!-- Main Content -->
<div class="main-content">
    <h2>Dashboard</h2>
    <p>Welcome to the Admin Dashboard!</p>

    <!-- Ticket cards with open status -->
    <div class="ds-ticket-cards">
        <h3>Open Tickets</h3>
        <?php
        // Fetch all tickets with status 'open'
        $ticketByStatus = new ticketModel($dbconnect);
        $ticketByStatus = $ticketByStatus->getTicketsByStatus('open');

        if (!empty($ticketByStatus) && count($ticketByStatus) > 0) {
            foreach ($ticketByStatus as $ticket) {
                echo "<h4>" . htmlspecialchars($ticket['title']) . "</h4>";
                echo "<p>Status: " . htmlspecialchars($ticket['status']) . "</p>";
                echo "<p>Created At: " . htmlspecialchars($ticket['created_at']) . "</p>";
            }
        } else {
            echo "<p>No open tickets found.</p>";
        }
        ?>
    </div>

    <!-- Ticket cards with Tech Working status -->
    <div class="ds-ticket-cards">
        <h2>Tickets in Tech Working Status</h2>
        <?php
        // Fetch all tickets with status 'tech_working'
        $ticketByStatus = new ticketModel($dbconnect);
        $ticketByStatus = $ticketByStatus->getTicketsByStatus('tech_working');

        if (!empty($ticketByStatus) && count($ticketByStatus) > 0) {
            foreach ($ticketByStatus as $ticket) {
                echo "<h3>" . htmlspecialchars($ticket['title']) . "</h3>";
                echo "<p>Status: " . htmlspecialchars($ticket['status']) . "</p>";
                echo "<p>Created At: " . htmlspecialchars($ticket['created_at']) . "</p>";
            }
        } else {
            echo "<p>No tickets in tech working status found.</p>";
        }
        ?>
    </div>

    <!-- Tickets closed -->
    <div class="ds-ticket-cards">
        <h2>Closed Tickets</h2>
        <?php
        // Fetch all tickets with status 'closed'
        $ticketByStatus = new ticketModel($dbconnect);
        $ticketByStatus = $ticketByStatus->getTicketsByStatus('closed');

        if (!empty($ticketByStatus) && count($ticketByStatus) > 0) {
            foreach ($ticketByStatus as $ticket) {
                echo "<h3>" . htmlspecialchars($ticket['title']) . "</h3>";
                echo "<p>Status: " . htmlspecialchars($ticket['status']) . "</p>";
                echo "<p>Created At: " . htmlspecialchars($ticket['created_at']) . "</p>";
            }
        } else {
            echo "<p>No closed tickets found.</p>";
        }
        ?>
    </div>

</div>