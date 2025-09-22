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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #34495e;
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
            padding: 0;
            list-style: none;
        }

        .sidebar-menu li {
            border-bottom: 1px solid #34495e;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            gap: 12px;
        }

        .sidebar-menu a:hover {
            background-color: #34495e;
        }

        .sidebar-menu a.active {
            background-color: #3498db;
        }

        .sidebar-menu .icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .dashboard-header h1 {
            font-size: 2.5em;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .dashboard-header p {
            color: #7f8c8d;
            font-size: 1.1em;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .stat-icon.loans { background-color: #f39c12; }
        .stat-icon.lends { background-color: #27ae60; }
        .stat-icon.success { background-color: #e67e22; }

        .stat-info h3 {
            font-size: 2em;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #7f8c8d;
            font-size: 0.95em;
        }

        /* Charts Container */
        .charts-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            color: #2c3e50;
            font-size: 1.3em;
        }

        .chart-period {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .charts-container {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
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
                <div class="chart-container">
                    <canvas id="loanChart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <h3>Lending Activity</h3>
                    <span class="chart-period">Last 6 Months</span>
                </div>
                <div class="chart-container">
                    <canvas id="lendingChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Loan Activity Chart
        const loanCtx = document.getElementById('loanChart').getContext('2d');
        new Chart(loanCtx, {
            type: 'bar',
            data: {
                labels: [
                    <?php 
                    for ($i = 5; $i >= 0; $i--) {
                        echo '"' . date('M Y', strtotime("-$i months")) . '"';
                        if ($i > 0) echo ',';
                    }
                    ?>
                ],
                datasets: [{
                    label: 'Loan Requests',
                    data: <?php echo json_encode($loan_activity); ?>,
                    backgroundColor: 'rgba(52, 152, 219, 0.8)',
                    borderColor: 'rgba(52, 152, 219, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        },
                        ticks: {
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Lending Activity Chart
        const lendingCtx = document.getElementById('lendingChart').getContext('2d');
        new Chart(lendingCtx, {
            type: 'bar',
            data: {
                labels: [
                    <?php 
                    for ($i = 5; $i >= 0; $i--) {
                        echo '"' . date('M Y', strtotime("-$i months")) . '"';
                        if ($i > 0) echo ',';
                    }
                    ?>
                ],
                datasets: [{
                    label: 'Lending Activity',
                    data: <?php echo json_encode($lending_activity); ?>,
                    backgroundColor: 'rgba(46, 204, 113, 0.8)',
                    borderColor: 'rgba(46, 204, 113, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        },
                        ticks: {
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }

        // Add mobile menu button if needed
        if (window.innerWidth <= 768) {
            const mobileBtn = document.createElement('button');
            mobileBtn.innerHTML = '☰';
            mobileBtn.style.cssText = `
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: #3498db;
                color: white;
                border: none;
                padding: 10px;
                border-radius: 5px;
                font-size: 18px;
                cursor: pointer;
            `;
            mobileBtn.onclick = toggleSidebar;
            document.body.appendChild(mobileBtn);
        }
    </script>
</body>
</html>