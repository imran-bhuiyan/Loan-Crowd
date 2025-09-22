<!-- user_sidebar.php -->
<?php
// Start session if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="sidebar">
        <div class="sidebar-header">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div>
                    <div><?php echo htmlspecialchars($user['name']); ?></div>
                </div>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active">
                <span class="icon">🏠</span> Dashboard
            </a></li>
            <li><a href="loan-request.php">
                <span class="icon">💰</span> Loan Request
            </a></li>
            <li><a href="create_campaign.php">
                <span class="icon">🎯</span> Create Campaign
            </a></li>
            <li><a href="proposals_list.php">
                <span class="icon">💡</span> My Proposals
            </a></li>
            <li><a href="my-contracts.php">
                <span class="icon">📋</span> My Contracts
            </a></li>
            <li><a href="crowdfunding.php">
                <span class="icon">👥</span> Crowdfunding
            </a></li>
            <li><a href="campaigns.php">
                <span class="icon">📊</span> Browse Campaigns
            </a></li>
            <li><a href="my-loan-requests.php">
                <span class="icon">📄</span> My Loan Requests
            </a></li>
            <li><a href="profile.php">
                <span class="icon">👤</span> Profile
            </a></li>
        </ul>
        
        <a href="logout.php" class="logout-btn">
            <span class="icon">🚪</span> Logout
        </a>
    </div>