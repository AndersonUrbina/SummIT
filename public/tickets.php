<!-- Database Connection -->
<?php
require_once __DIR__ . '/../config/db_connector.php';
?>

<!-- Ticket model -->
<?php
require_once __DIR__ . '/../models/ticketModel.php';
?>

<?php
// User auth.php and require login to access page
require_once __DIR__ . "/../auth/auth.php";
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../static/CSS/main.css">
        <title>Admin - Tickets Page</title>
    </head>
<body>

<!-- Sidebar -->
<?php
require_once __DIR__ . '/../includes/userSidebar.php';   
?>

<div class="main-content">
    <h1>My Tickets</h1>

    <div class="table-container">
        <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Impact</th>
                <th>Created At</th>
            </tr>
        </thead>
            <tbody>
                <?php
                $ticketModel = new ticketModel($dbconnect);
                $myTickets = $ticketModel->getTicketByRequestorId($_SESSION['user_id']);

                if (!empty($myTickets)): ?>
                    <?php foreach ($myTickets as $ticket): ?>
                        <tr>
                            <td><?= htmlspecialchars($ticket['title']) ?></td>
                            <td><span class="badge badge-<?= htmlspecialchars($ticket['status']) ?>"><?= htmlspecialchars($ticket['status']) ?></span></td>
                            <td><?= htmlspecialchars($ticket['impact']) ?></td>
                            <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($ticket['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">No tickets found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>   

</body>
</html>