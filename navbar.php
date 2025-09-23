<!-- navbar.php -->
<?php
// Start session if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar">
    <div class="navbar-left">
        <a href="index.php" style="font-size: 24px;">LoanCrowd</a>
    </div>
    <div class="navbar-right">
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if(($_SESSION['role'] ?? 'user') === 'admin'): ?>
                <a href="admin_dashboard.php">Admin</a>
            <?php endif; ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="contact.php">Contact</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Signup</a>
            <a href="contact.php">Contact</a>
        <?php endif; ?>
    </div>
</nav>
