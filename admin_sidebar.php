<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

// Default admin name
$adminName = "Admin";

// If admin is logged in (session has user_id), fetch name from DB
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $adminName = $row['name'];
    }

    $stmt->close();
}

$conn->close();
?>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.sidebar {
    width: 250px;
    background-color: #040404;
    color: white;
    height: 100vh;
    display: flex;
    flex-direction: column;
}

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid #444;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background-color: #3498db;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
}

.sidebar-menu {
    list-style: none;
    margin: 0;
    padding: 0;
    flex: 1;
}

.sidebar-menu li {
    border-bottom: 1px solid #444;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: white;
    text-decoration: none;
    gap: 12px;
    transition: background 0.3s;
}

.sidebar-menu a:hover {
    background-color: #555;
}

.sidebar-menu a.active {
    background-color: #555;
}

.logout-btn {
    margin: 20px;
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    display: block;
}

.logout-btn:hover {
    background-color: #c0392b;
}
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($adminName, 0, 1)); ?>
            </div>
            <div>
                <?php echo htmlspecialchars($adminName); ?>
            </div>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li><a href="admin_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="admin_create_campaign.php"><i class="fa-solid fa-plus-circle"></i> Create Campaign</a></li>
        <li><a href="admin_manage_campaign.php"><i class="fa-solid fa-cogs"></i> Manage Campaign</a></li>
        <li><a href="admin_contact.php"><i class="fa-solid fa-envelope"></i> Contact Us</a></li>
        <li><a href="admin_profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>
    </ul>

    <div style="margin-top: auto; padding: 20px;">
        <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<script>
const currentPage = window.location.pathname.split('/').pop();
const links = document.querySelectorAll('.sidebar-menu a');

links.forEach(link => {
    if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
    }
});
</script>
