<!-- navbar.php -->
<?php
// Start session if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
/* Simple black-and-white navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background-color: #000; /* black */
    color: #fff; /* white text */
    font-family: Arial, sans-serif;
}

.navbar a {
    color: #fff;
    text-decoration: none;
    margin: 0 15px;
    font-weight: bold;
}

.navbar a:hover {
    text-decoration: underline;
}

.navbar-left, .navbar-right {
    display: flex;
    align-items: center;
}
</style>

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
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Signup</a>
        <?php endif; ?>
    </div>
</nav>
