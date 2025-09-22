<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
   header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user information
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Get total loans amount for the user (as borrower)
$stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total_loans FROM loan_requests WHERE borrower_id = ? AND status IN ('accepted', 'completed')");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_loans = $row ? $row['total_loans'] : 0;
$stmt->close();

// Get total lending amount (as lender)
$stmt = $conn->prepare("SELECT COALESCE(SUM(lc.total_amount), 0) as total_lends FROM loan_contracts lc WHERE lc.lender_id = ? AND lc.status IN ('active', 'completed')");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_lends = $row ? $row['total_lends'] : 0;
$stmt->close();

// Calculate success rate (completed contracts / total contracts)
$stmt = $conn->prepare("SELECT COUNT(*) as total_contracts, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_contracts FROM loan_contracts WHERE borrower_id = ? OR lender_id = ?");
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$contract_stats = $result->fetch_assoc();
$stmt->close();
$success_rate = $contract_stats['total_contracts'] > 0 ? 
    round(($contract_stats['completed_contracts'] / $contract_stats['total_contracts']) * 100) : 85;

// Get loan activity data for last 6 months
$loan_activity = [];
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM loan_requests WHERE borrower_id = ? AND DATE_FORMAT(created_at, '%Y-%m') = ?");
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $stmt->bind_param("is", $user_id, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $loan_activity[] = $row ? (int)$row['count'] : 0;
}
$stmt->close();

// Get lending activity data for last 6 months
$lending_activity = [];
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM loan_contracts WHERE lender_id = ? AND DATE_FORMAT(start_date, '%Y-%m') = ?");
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $stmt->bind_param("is", $user_id, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $lending_activity[] = $row ? (int)$row['count'] : 0;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LoanCrowd</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include 'user_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-header">
            <h1>Dashboard Overview</h1>
            <p>Your Activity & Performance</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon loans">💰</div>
                <div class="stat-info">
                    <h3>BDT <?php echo number_format($total_loans); ?></h3>
                    <p>Total Loans</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lends">📊</div>
                <div class="stat-info">
                    <h3>BDT <?php echo number_format($total_lends); ?></h3>
                    <p>Total Lends</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon success">🎯</div>
                <div class="stat-info">
                    <h3><?php echo $success_rate; ?>%</h3>
                    <p>Success Rate</p>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-container">
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Loan Activity</h3>
                    <span class="chart-period">Last 6 Months</span>
                </div>
                <div class="chart-container" id="loanChart"></div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Lending Activity</h3>
                    <span class="chart-period">Last 6 Months</span>
                </div>
                <div class="chart-container" id="lendingChart"></div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Initialize basic bar charts
        document.addEventListener('DOMContentLoaded', function() {
            const loanActivity = <?php echo json_encode($loan_activity); ?>;
            const lendingActivity = <?php echo json_encode($lending_activity); ?>;
            
            // Create loan activity chart
            LoanCrowd.createBarChart('loanChart', loanActivity, 'Loan Requests');
            
            // Create lending activity chart
            LoanCrowd.createBarChart('lendingChart', lendingActivity, 'Lending Activity');
        });
    </script>
</body>
</html>
                <span class="icon">🏠</span> Dashboard

            </a></li>

            <li><a href="loan-request.php">

                <span class="icon">💰</span> Loan Request

            </a></li>

            <li><a href="my-proposals.php">

                <span class="icon">💡</span> My Proposals

            </a></li>

            <li><a href="my-contracts.php">

                <span class="icon">📋</span> My Contracts

            </a></li>

            <li><a href="crowdfunding.php">

                <span class="icon">👥</span> Crowdfunding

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



    <!-- Main Content -->

    <div class="main-content">

        <div class="dashboard-header">

            <h1>Dashboard Overview</h1>

            <p>Your Activity & Performance</p>

        </div>



        <!-- Stats Cards -->

        <div class="stats-container">

            <div class="stat-card">

                <div class="stat-icon loans">💰</div>

                <div class="stat-info">

                    <h3>BDT <?php echo number_format($total_loans); ?></h3>

                    <p>Total Loans</p>

                </div>

            </div>

            

            <div class="stat-card">

                <div class="stat-icon lends">📊</div>

                <div class="stat-info">

                    <h3>BDT <?php echo number_format($total_lends); ?></h3>

                    <p>Total Lends</p>

                </div>

            </div>

            

            <div class="stat-card">

                <div class="stat-icon success">🎯</div>

                <div class="stat-info">

                    <h3><?php echo $success_rate; ?>%</h3>

                    <p>Success Rate</p>

                </div>

            </div>

        </div>



        <!-- Charts -->

        <div class="charts-container">

            <div class="chart-card">

                <div class="chart-header">

                    <h3>Loan Activity</h3>

                    <span class="chart-period">Last 6 Months</span>

                </div>

                <div class="chart-container" id="loanChart"></div>
            </div>

            

            <div class="chart-card">

                <div class="chart-header">

                    <h3>Lending Activity</h3>

                    <span class="chart-period">Last 6 Months</span>

                </div>

                <div class="chart-container" id="lendingChart"></div>
            </div>

        </div>

    </div>



    <script src="assets/js/main.js"></script>
    <script>

        // Initialize basic bar charts
        document.addEventListener('DOMContentLoaded', function() {
            const loanActivity = <?php echo json_encode($loan_activity); ?>;
            const lendingActivity = <?php echo json_encode($lending_activity); ?>;
            
            // Create loan activity chart
            LoanCrowd.createBarChart('loanChart', loanActivity, 'Loan Requests');
            
            // Create lending activity chart
            LoanCrowd.createBarChart('lendingChart', lendingActivity, 'Lending Activity');
        });
    </script>

</body>

</html>
