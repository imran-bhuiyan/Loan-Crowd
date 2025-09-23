<!-- admin_sidebar.php -->
<?php
// Start session if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
/* Admin Sidebar Styles */
.sidebar {
    width: 250px;
    background: #0e141a;
    color: #fff;
    display: flex;
    flex-direction: column;
}

.sidebar .brand {
    padding: 16px 18px;
    border-bottom: 1px solid rgba(255,255,255,.08);
    font-weight: bold;
}

.sidebar .user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    color: #c9d4df;
}

.menu {
    flex: 1;
    padding: 8px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #c9d4df;
    text-decoration: none;
    padding: 10px 12px;
    border-radius: 8px;
    margin: 4px 6px;
    transition: all 0.3s ease;
}

.menu a.active, .menu a:hover {
    background: #24313d;
    color: #fff;
}

.bottom {
    padding: 12px 16px;
    border-top: 1px solid rgba(255,255,255,.08);
}

.bottom a {
    color: #c9d4df;
    text-decoration: none;
}

.bottom a:hover {
    color: #fff;
}

/* Responsive Design */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        min-height: auto;
    }
}
</style>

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
