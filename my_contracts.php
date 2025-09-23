<?php
include 'session.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

// Fetch contracts as borrower (mysqli)
$borrower_query = "SELECT lc.*, u.name as lender_name, lr.description 
                   FROM loan_contracts lc 
                   JOIN users u ON lc.lender_id = u.user_id 
                   JOIN loan_requests lr ON lc.loan_id = lr.loan_id 
                   WHERE lc.borrower_id = ? 
                   ORDER BY lc.start_date DESC";

$borrower_contracts = [];
if ($stmt = $conn->prepare($borrower_query)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $borrower_contracts[] = $row;
        }
    }
    $stmt->close();
}

// Fetch contracts as lender (mysqli)
$lender_query = "SELECT lc.*, u.name as borrower_name, lr.description 
                 FROM loan_contracts lc 
                 JOIN users u ON lc.borrower_id = u.user_id 
                 JOIN loan_requests lr ON lc.loan_id = lr.loan_id 
                 WHERE lc.lender_id = ? 
                 ORDER BY lc.start_date DESC";

$lender_contracts = [];
if ($stmt = $conn->prepare($lender_query)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $lender_contracts[] = $row;
        }
    }
    $stmt->close();
}
?>
<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Contracts - CrediFlow</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Override sidebar styles to match my_proposals.php */
        .sidebar {
            width: 250px !important;
            background-color: #040404 !important;
            color: white;
            padding: 0 !important;
            position: fixed !important;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        /* Main content positioned correctly beside fixed sidebar */
        .main-content {
            margin-left: 250px; /* Account for fixed sidebar width */
            padding: 30px;
            width: calc(100% - 250px); /* Full width minus sidebar */
            min-height: 100vh;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 28px;
        }

        .header p {
            color: #666;
            margin: 5px 0 0 0;
        }

        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
        }

        .tab {
            padding: 15px 30px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            color: #666;
            font-weight: bold;
        }

        .tab.active {
            color: #2c3e50;
            border-bottom-color: #3498db;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .contract-list {
            max-width: 800px;
            margin: 0 auto;
        }

        .contract-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .contract-avatar {
            width: 50px;
            height: 50px;
            background: #34495e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            margin-right: 20px;
        }

        .contract-info {
            flex: 1;
        }

        .contract-name {
            font-weight: bold;
            font-size: 16px;
            color: #2c3e50;
            margin: 0 0 5px 0;
        }

        .contract-details {
            color: #666;
            font-size: 12px;
            margin: 2px 0;
        }

        .contract-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .contract-status {
            text-align: center;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: inline-block;
        }

        .status-active {
            background: #3498db;
            color: white;
        }

        .status-completed {
            background: #27ae60;
            color: white;
        }

        .status-defaulted {
            background: #e74c3c;
            color: white;
        }

        .rating {
            display: flex;
            gap: 2px;
            margin: 5px 0;
        }

        .star {
            color: #f1c40f;
            font-size: 14px;
        }

        .star.empty {
            color: #ddd;
        }

        .rate-btn {
            background: #34495e;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 11px;
            cursor: pointer;
        }

        .rate-btn:hover {
            background: #2c3e50;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }
            
            .contract-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .contract-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .rate-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <?php include "sidebar.php"; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>My Contracts</h1>
                <p>View your successful contracts as a borrower or lender.</p>
            </div>

            <div class="tabs">
                <div class="tab active" onclick="switchTab('borrower', this)">As Borrower</div>
                <div class="tab" onclick="switchTab('lender', this)">As Lender</div>
            </div>

            <!-- As Borrower Tab -->
            <div id="borrower-tab" class="tab-content active">
                <div class="contract-list">
                    <?php if (!empty($borrower_contracts)): ?>
                        <?php foreach ($borrower_contracts as $contract): ?>
                            <div class="contract-card">
                                <div class="contract-avatar">
                                    <?php echo strtoupper(substr($contract['lender_name'], 0, 1)); ?>
                                </div>
                                <div class="contract-info">
                                    <h3 class="contract-name"><?php echo htmlspecialchars($contract['lender_name']); ?></h3>
                                    <div class="contract-details">Amount: BDT <?php echo number_format($contract['total_amount'], 0); ?></div>
                                    <div class="contract-details">Interest: <?php echo $contract['interest_rate'] ?? '8.5'; ?>%</div>
                                    <div class="contract-details">Duration: <?php echo $contract['duration_months'] ?? '24'; ?> months</div>
                                    <div class="contract-details">Due Date: <?php echo date('d M Y', strtotime($contract['end_date'])); ?></div>
                                </div>
                                <div class="contract-right">
                                    <div class="contract-status">
                                        <span class="status-badge status-<?php echo $contract['status']; ?>">
                                            <?php echo ucfirst($contract['status']); ?>
                                        </span>
                                        <div class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="star <?php echo $i <= 4 ? '' : 'empty'; ?>">★</span>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <button class="rate-btn">Rate</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Sample data for demonstration -->
                        <div class="contract-card">
                            <div class="contract-avatar">M</div>
                            <div class="contract-info">
                                <h3 class="contract-name">Sarah M.</h3>
                                <div class="contract-details">Amount: BDT 25,000</div>
                                <div class="contract-details">Interest: 8.5%</div>
                                <div class="contract-details">Duration: 24 months</div>
                                <div class="contract-details">Due Date: 15 December 2025</div>
                            </div>
                            <div class="contract-right">
                                <div class="contract-status">
                                    <span class="status-badge status-active">In Progress</span>
                                    <div class="rating">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star empty">★</span>
                                    </div>
                                </div>
                                <button class="rate-btn">Rate</button>
                            </div>
                        </div>

                        <div class="contract-card">
                            <div class="contract-avatar">M</div>
                            <div class="contract-info">
                                <h3 class="contract-name">Sarah M.</h3>
                                <div class="contract-details">Amount: BDT 25,000</div>
                                <div class="contract-details">Interest: 8.5%</div>
                                <div class="contract-details">Duration: 24 months</div>
                                <div class="contract-details">Due Date: 15 December 2025</div>
                            </div>
                            <div class="contract-right">
                                <div class="contract-status">
                                    <span class="status-badge status-active">In Progress</span>
                                    <div class="rating">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star empty">★</span>
                                    </div>
                                </div>
                                <button class="rate-btn">Rate</button>
                            </div>
                        </div>

                        <div class="contract-card">
                            <div class="contract-avatar">M</div>
                            <div class="contract-info">
                                <h3 class="contract-name">Sarah M.</h3>
                                <div class="contract-details">Amount: BDT 35,000</div>
                                <div class="contract-details">Interest: 9.5%</div>
                                <div class="contract-details">Duration: 24 months</div>
                                <div class="contract-details">Due Date: 15 November 2024</div>
                            </div>
                            <div class="contract-right">
                                <div class="contract-status">
                                    <span class="status-badge status-completed">Completed</span>
                                    <div class="rating">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star empty">★</span>
                                    </div>
                                </div>
                                <button class="rate-btn">Rate</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- As Lender Tab -->
            <div id="lender-tab" class="tab-content">
                <div class="contract-list">
                    <?php if (!empty($lender_contracts)): ?>
                        <?php foreach ($lender_contracts as $contract): ?>
                            <div class="contract-card">
                                <div class="contract-avatar">
                                    <?php echo strtoupper(substr($contract['borrower_name'], 0, 1)); ?>
                                </div>
                                <div class="contract-info">
                                    <h3 class="contract-name"><?php echo htmlspecialchars($contract['borrower_name']); ?></h3>
                                    <div class="contract-details">Amount: BDT <?php echo number_format($contract['total_amount'], 0); ?></div>
                                    <div class="contract-details">Interest: <?php echo $contract['interest_rate'] ?? '8.5'; ?>%</div>
                                    <div class="contract-details">Duration: <?php echo $contract['duration_months'] ?? '24'; ?> months</div>
                                    <div class="contract-details">Due Date: <?php echo date('d M Y', strtotime($contract['end_date'])); ?></div>
                                </div>
                                <div class="contract-right">
                                    <div class="contract-status">
                                        <span class="status-badge status-<?php echo $contract['status']; ?>">
                                            <?php echo ucfirst($contract['status']); ?>
                                        </span>
                                        <div class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="star <?php echo $i <= 4 ? '' : 'empty'; ?>">★</span>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <button class="rate-btn">Rate</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Sample data for demonstration -->
                        <div class="contract-card">
                            <div class="contract-avatar">M</div>
                            <div class="contract-info">
                                <h3 class="contract-name">Sarah M.</h3>
                                <div class="contract-details">Amount: BDT 35,000</div>
                                <div class="contract-details">Interest: 9.5%</div>
                                <div class="contract-details">Duration: 24 months</div>
                                <div class="contract-details">Due Date: 15 December 2025</div>
                            </div>
                            <div class="contract-right">
                                <div class="contract-status">
                                    <span class="status-badge status-active">In Progress</span>
                                    <div class="rating">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star empty">★</span>
                                    </div>
                                </div>
                                <button class="rate-btn">Rate</button>
                            </div>
                        </div>

                        <div class="contract-card">
                            <div class="contract-avatar">M</div>
                            <div class="contract-info">
                                <h3 class="contract-name">Sarah M.</h3>
                                <div class="contract-details">Amount: BDT 25,000</div>
                                <div class="contract-details">Interest: 9.5%</div>
                                <div class="contract-details">Duration: 24 months</div>
                                <div class="contract-details">Due Date: 15 December 2025</div>
                            </div>
                            <div class="contract-right">
                                <div class="contract-status">
                                    <span class="status-badge status-completed">Completed</span>
                                    <div class="rating">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star empty">★</span>
                                    </div>
                                </div>
                                <button class="rate-btn">Rate</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName, el) {
            document.querySelectorAll('.tab').forEach(function(tab) {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-content').forEach(function(content) {
                content.classList.remove('active');
            });

            if (el) {
                el.classList.add('active');
            }
            document.getElementById(tabName + '-tab').classList.add('active');
        }
    </script>
</body>
</html>