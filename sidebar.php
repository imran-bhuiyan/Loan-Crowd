<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

// Default user name
$userName = "Guest";

// If user is logged in (session has user_id), fetch name from DB
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $userName = $row['name'];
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
    position: fixed;
    height: 100vh;
    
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
    position: absolute;
    bottom: 20px;
    left: 20px;
    right: 20px;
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
                <?php echo strtoupper(substr($userName, 0, 1)); ?>
            </div>
            <div>
                <?php echo htmlspecialchars($userName); ?>
            </div>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="loan_request.php"><i class="fa-solid fa-money-bill"></i> Loan Request</a></li>
        <li><a href="browse_loan_request.php"><i class="fa-solid fa-folder-open"></i> Browse Loans</a></li>

        <li><a href="my_proposals.php"><i class="fa-solid fa-lightbulb"></i> My Proposals</a></li>
        <li><a href="my_contracts.php"><i class="fa-solid fa-file-lines"></i> My Contracts</a></li>
        <li><a href="crowdfunding.php"><i class="fa-solid fa-users"></i> Crowdfunding</a></li>
        <li><a href="my_loans.php"><i class="fa-solid fa-file-invoice"></i> My Loans</a></li>
        <li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>
    </ul>

    <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<script>

links.forEach(link => {
    if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
    }
});
</script>
