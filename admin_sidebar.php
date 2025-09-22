<!-- admin_sidebar.php -->
<?php
// Start session if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<aside class="sidebar">
    <div class="brand">Admin Dashboard</div>
    <div class="user">👤 <span><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></span></div>
    <nav class="menu">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_create_campaign.php">Create Campaign</a>
        <a href="admin_manage_campaign.php">Manage Campaign</a>
        <a href="admin_contact.php">Contact Us</a>
        <a href="admin_profile.php">Profile</a>
    </nav>
    <div class="bottom">
        <a href="logout.php" style="color:#c9d4df;text-decoration:none">⎋ Logout</a>
    </div>
</aside>
