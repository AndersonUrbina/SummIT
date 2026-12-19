<!-- Database Connection -->
<?php
require_once __DIR__ . '/../../config/db_connector.php';
?>

<!-- User model -->
<?php
require_once __DIR__ . '/../../models/userModel.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../static/CSS/main.css">
        <title>Admin - Users Page</title>
    </head>
<body>

<?php
// User auth.php and require login to access page
require_once __DIR__ . "/../../auth/auth.php";
requireLogin();
?>

<?php
// Fetch before using job title
$jobTitles = pg_fetch_all(pg_query($dbconnect, 'SELECT * FROM job_title'));
?>   

<!-- Sidebar -->
<?php
require_once __DIR__ . '/../../includes/adminSidebar.php';   
?>

<div class="main-content">
    <h1>People</h1>
    <p>Welcome to the People's page!</p>

    <!-- Create User Dropdown -->
    <div class="create-container">
        <button class="create-toggle" onclick="toggleCreate('create-form')">+ Create User</button>

        <div id="create-form" class="create-dropdown">
            <form method="POST" action="create/createUser.php">
                <label>First Name:
                    <input type="text" name="first_name" required>
                </label>
                <label>Last Name:
                    <input type="text" name="last_name" required>
                </label>
                <label>Username:
                    <input type="text" name="username" required>
                </label>
                <label>Password:
                    <input type="password" name="password" required minlength="8">
                </label>
                <label>Email:
                    <input type="email" name="email" required>
                </label>
                <label>Role:
                    <select name="role">
                        <option value="employee">Employee</option>
                        <option value="admin">Admin</option>
                        <option value="vendor">Vendor</option>
                    </select>
                </label>
                <label>Job Title:
                    <select name="job_title_id">
                        <?php foreach ($jobTitles as $jobTitle): ?>
                            <option value="<?= $jobTitle['title_id'] ?>"><?= htmlspecialchars($jobTitle['title_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit" class="btn-submit">Create</button>
                <button type="button" class="btn-cancel" onclick="toggleCreate('create-form')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display all users like rows -->
        <?php
        // Fetch all users
        $userModel = new userModel($dbconnect);
        $allUsers = $userModel->getAllUsersWithDetails();

        echo "<div class='table-container'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>User Name</th>";
        echo "<th>username</th>";
        echo "<th>Job Title</th>";
        echo "<th>Employee Id</th>";
        echo "<th>Email</th>";
        echo "<th>Role</th>";
        echo "<th>Created At</th>";
        echo "</tr>";
        echo "</thead>";

        if (!empty($allUsers)) {
                echo "<tbody>";
            foreach ($allUsers as $user) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['user_name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                echo "<td>" . htmlspecialchars($user['job_title_name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['work_id']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                echo "<td>" . htmlspecialchars(date('Y-m-d H:i:s', strtotime($user['created_at']))) . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
        } else {
            echo "<p>No users found.</p>";
        }

        echo "</table>";
        echo "</div>";
        ?>
</div>
<script>
function toggleCreate(id) {
    const el = document.getElementById(id);
    el.classList.toggle('active');
} 
</script>
</body>
</html>