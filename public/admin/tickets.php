<!-- Database Connection -->
<?php
require_once __DIR__ . '/../../config/db_connector.php';
?>

<!-- Ticket/Asset model -->
<?php
require_once __DIR__ . '/../../models/ticketModel.php';
require_once __DIR__ . '/../../models/assetModel.php';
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
        <title>Admin - Tickets Page</title>
    </head>
<body>

<!-- Sidebar -->
<?php
require_once __DIR__ . '/../../includes/adminSidebar.php';   
?>

<!-- Call getAllUser function to display names instead of user_id -->
<?php
$userModel = new userModel($dbconnect);
$users = $userModel->getAllUsers();
?>   

<?php
$assetModel = new assetModel($dbconnect);
$assets = $assetModel->getAllAssets();
?>

<div class="main-content">
    <h1>Tickets</h1>
    <p>Welcome to the Tickets page!</p>

    <!-- Create User Dropdown -->
    <div class="create-container">
        <button class="create-toggle" onclick="toggleCreate('create-form')">+ Create Ticket</button>

        <div id="create-form" class="create-dropdown">
            <form method="POST" action="create/createTicket.php">
                <label>Title:
                    <input type="text" name="title" required>
                </label>
                <label>Requestor:
                    <select name="requestor_id">
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['user_id'] ?>"><?= htmlspecialchars($user['first_name']) . " " . htmlspecialchars($user['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Asset (optional):
                    <select name="asset_id">
                        <option value="">None</option>
                        <?php foreach ($assets as $asset): ?>
                            <option value="<?= $asset['asset_id'] ?>"><?= htmlspecialchars($asset['asset_name'] . ' - ' . $asset['asset_model']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>   
                <label>Description:
                    <textarea name="description" required></textarea>
                </label>
                <label>Impact:
                    <select name="impact">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </label>
                <label>Extra Contact (optional):
                    <select name="extra_contact">
                        <option value="">None</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['user_id'] ?>"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>   
                <button type="submit" class="btn-submit">Create</button>
                <button type="button" class="btn-cancel" onclick="toggleCreate('create-form')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display all tickets like rows -->
     <div class="ticket-rows">
        <?php
        // Fetch all tickets
        $ticketModel = new ticketModel($dbconnect);
        $allTickets = $ticketModel->getAllWithTicketsWithRequestor();

        echo "<div class='table-container'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Title</th>";
        echo "<th>Requestor</th>";
        echo "<th>Asset ID</th>";
        echo "<th>Status</th>";
        echo "<th>Priority</th>";
        echo "<th>Impact</th>";
        echo "<th>Created At</th>";
        echo "<th>Due Date</th>";
        echo "</tr>";
        echo "</thead>";

        if (!empty($allTickets)) {
                echo "<tbody>";
            foreach ($allTickets as $ticket) {
                echo "<tr>";
                        echo "<td>" . htmlspecialchars($ticket['title']) . "</td>";
                        echo "<td>" . htmlspecialchars($ticket['requestor_name'] ?? $ticket['requestor_id']) . "</td>";
                        echo "<td>". htmlspecialchars($ticket["asset_id"]) . "</td>";
                        echo "<td><span class=\"badge badge-" . htmlspecialchars($ticket['status']) . "\">" . htmlspecialchars($ticket['status']) . "</span></td>";
                        echo "<td>" . htmlspecialchars($ticket['priority'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($ticket['impact']) . "</td>";
                        echo "<td>" . htmlspecialchars(date('Y-m-d H:i', strtotime($ticket['created_at']))) . "</td>";
                        echo "<td>" . ($ticket['due_date'] ? htmlspecialchars(date('Y-m-d H:i', strtotime($ticket['due_date']))) : 'N/A') . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
        } else {
            echo "<p>No tickets found.</p>";
        }

        echo "</table>";
        echo "</div>";
        ?>
     </div>
</div>

<script>
function toggleCreate(id) {
    const el = document.getElementById(id);
    el.classList.toggle('active');
} 
</script>
</body>
</html>