<!-- Side naveigation bar -->
<?php require_once __DIR__ . '/../auth/auth.php'; requireLogin(); ?>

<aside>
    <div class="sidebar-header">
        <img src="/System_Analysis/SummIT/public/static/img/ticket.png" alt="Ticket Icon" style="width:50px;height:50px;">
        <h1>SummIT</h1>
    </div>

    <div class="sidebar-login-section">
        
        <p><?= htmlspecialchars($_SESSION['username']) ?></p>
    </div>

    <ul class="list-unstyled components">
        <li><a href="/System_Analysis/SummIT/public/index.php">Dashboard</a></li>
        <li><a href="/System_Analysis/SummIT/public/tickets.php">My Tickets</a></li>
        <li><a href="/System_Analysis/SummIT/public/about_us.php">About Us</a></li>
        <li><a href="/System_Analysis/SummIT/public/logout.php">Logout</a></li>
    </ul>
</aside>   