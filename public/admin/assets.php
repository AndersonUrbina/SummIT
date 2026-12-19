<!-- Database Connection -->
<?php
require_once __DIR__ . '/../../config/db_connector.php';
?>

<!-- Asset model -->
<?php
require_once __DIR__ . '/../../models/assetModel.php';
?>

<?php
// User auth.php and require login to access page
require_once __DIR__ . "/../../auth/auth.php";
requireLogin();
?>

<?php
// Fetch before using manufacturer name
$manufacturers = pg_fetch_all(pg_query($dbconnect, 'SELECT * FROM manufacturers'));
?>   

<?php
// Fetch users corresponding to assign ticket users
$userModel = new userModel($dbconnect);
$users = $userModel->getAllUsers();
?>

<?php
// Fetch all assets to select statuses
$assetModel = new AssetModel($dbconnect);
$assets = $assetModel->getAllAssets();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../static/CSS/main.css">
        <title>Admin - Assets Page</title>
    </head>
<body>

<!-- Sidebar -->
<?php
require_once __DIR__ . '/../../includes/adminSidebar.php';   
?>

<div class="main-content">
    <h1>Assets</h1>
    <p>Welcome to the Assets page!</p>

    <!-- Create User Dropdown -->
    <div class="create-container">
        <button class="create-toggle" onclick="toggleCreate('create-form')">+ Create Asset</button>

        <div id="create-form" class="create-dropdown">
            <form method="POST" action="create/createAsset.php">
                <label>Asset Name:
                    <input type="text" name="asset_name" required>
                </label>
                <label>Name Tag (e.g. IT000XXX):
                    <input type="text" name="name_tag" required>
                </label>
                <label>Asset Model:
                    <input type="text" name="asset_model" required>
                </label>
                <label>Status:
                    <select name="status">
                        <option value="In Use">In Use</option>
                        <option value="Inventory">Inventory</option>
                        <option value="Retired">Retired</option>
                        <option value="Suspended">Suspended</option>
                    </select>
                </label>
                <label>Assigned User:
                    <select name="assigned_to_user_id">
                        <option value="" selected>-- Unassigned --</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= (int)$user['user_id'] ?>">
                                <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Manufacturer:
                    <select name="manufacturer_id" required>
                        <?php foreach ($manufacturers as $manufacturer): ?>
                            <option value="<?= $manufacturer['manufacturer_id'] ?>"><?= htmlspecialchars($manufacturer['manufacturer_name']) ?></option>   
                        <?php endforeach; ?>
                    </select>
                </label> 
                <button type="submit" class="btn-submit">Create</button>
                <button type="button" class="btn-cancel" onclick="toggleCreate('create-form')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display all assets like rows -->
     <div class="asset-rows">
        <?php
        // Fetch all assets
        $assetModel = new assetModel($dbconnect);
        $allAssets = $assetModel->getAllAssetsWithDetails();

        echo "<div class='table-container'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Asset Name</th>";
        echo "<th>Assigned User</th>";
        echo "<th>Manufacturer</th>";
        echo "<th>Asset Model</th>";
        echo "<th>Created At</th>";
        echo "</tr>";
        echo "</thead>";

        if (!empty($allAssets)) {
                echo "<tbody>";
            foreach ($allAssets as $asset) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($asset['asset_name']) . "</td>";
                // Check if the asset is assigned to a user and display the assigned user's name or "Not Assigned"
                if ($asset['assigned_to_user_id'] === null) {
                    echo "<td>Not Assigned</td>";
                } else {
                    echo "<td>" . htmlspecialchars($asset['assigned_user_name']) . "</td>";
                }
                echo "<td>" . htmlspecialchars($asset['manufacturer_name']) . "</td>";
                echo "<td>" . htmlspecialchars($asset['asset_model']) . "</td>";
                // Display created_at date in a more readable format
                echo "<td>" . htmlspecialchars(date('Y-m-d H:i:s', strtotime($asset['created_at']))) . "</td>";
                echo "</tr>";
            }
            echo "</body>";
        } else {
            echo "<p>No assets found.</p>";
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