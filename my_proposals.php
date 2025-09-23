<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Fetch user information for sidebar (MySQLi)
$user = ['name' => 'User1'];
if ($user_stmt = $conn->prepare("SELECT name FROM users WHERE user_id = ?")) {
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $result = $user_stmt->get_result();
    if ($result) {
        $row = $result->fetch_assoc();
        if ($row) { $user = $row; }
    }
    $user_stmt->close();
}

// Fetch user's proposals (MySQLi)
$proposals = [];
$query = "SELECT lp.*, lr.amount, lr.description as loan_description, u.name as borrower_name 
          FROM loan_proposals lp 
          JOIN loan_requests lr ON lp.loan_id = lr.loan_id 
          JOIN users u ON lr.borrower_id = u.user_id 
          WHERE lp.lender_id = ? 
          ORDER BY lp.created_at DESC";

if ($stmt = $conn->prepare($query)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $proposals[] = $row;
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Proposals - CrediFlow</title>
    <style>
        * { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: whitesmoke; color: #333; }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            padding-top: 90px; /* space for fixed header */
            min-height: 100vh;
        }

        .page-title-fixed {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            z-index: 200;
            font-size: 28px;
            font-weight: bold;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-top: 20px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }

        .proposals-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .proposal-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
            transition: box-shadow 0.2s ease;
        }

        .proposal-item:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }

        .proposal-info {
            flex: 1;
        }

        .proposal-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .proposal-details {
            margin-bottom: 15px;
        }

        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .detail-item {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .borrower-info {
            color: #888;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .proposal-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-accepted {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .btn {
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #fff;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn:hover {
            background-color: #f5f5f5;
            border-color: #333;
        }

        .btn-primary {
            background-color: #333;
            color: white;
            border-color: #333;
        }

        .btn-primary:hover {
            background-color: #000;
            border-color: #000;
        }

        .no-proposals {
            padding: 60px 40px;
            text-align: center;
            color: #666;
            background-color: #fff;
        }

        .no-proposals h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: #333;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 8px;
            width: 500px;
            max-width: 90%;
            position: relative;
        }

        .close {
            position: absolute;
            right: 15px;
            top: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .close:hover {
            color: #333;
        }

        .modal h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            margin: 15px 0;
        }

        .timeline-icon {
            margin-right: 15px;
            font-size: 18px;
        }

        .timeline-content h4 {
            margin: 0;
            color: #333;
        }

        .timeline-date {
            color: #666;
            font-size: 12px;
            margin-top: 2px;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .proposals-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include "sidebar.php"; ?>

    <div class="page-title-fixed">
        <i class="fa-solid fa-briefcase" style="color:#3498db; margin-right:8px;"></i>
        My Proposals
    </div>

    <div class="main-content">

        <div class="proposals-container">
            <?php if (!empty($proposals)): ?>
                <?php foreach ($proposals as $proposal): ?>
                    <div class="proposal-item">
                        <div class="proposal-info">
                            <div class="proposal-title">
                                <?php echo htmlspecialchars($proposal['loan_description'] ?? 'Loan Request'); ?>
                            </div>
                            
                            <div class="proposal-details">
                                <div class="amount">BDT <?php echo number_format($proposal['amount'], 0); ?></div>
                                <div class="detail-item">Interest: <?php echo $proposal['interest_rate']; ?>%</div>
                                <div class="detail-item">Duration: <?php echo $proposal['duration_months']; ?> months</div>
                                <div class="detail-item">Offered: <?php echo date('M d, Y', strtotime($proposal['created_at'])); ?></div>
                            </div>
                            
                            <div class="borrower-info">
                                Borrower: <?php echo htmlspecialchars($proposal['borrower_name']); ?>
                            </div>
                        </div>
                        
                        <div class="proposal-actions">
                            <span class="status-badge status-<?php echo $proposal['status']; ?>">
                                <?php echo ucfirst($proposal['status']); ?>
                            </span>
                            <button class="btn btn-primary" onclick="trackProposal(<?php echo $proposal['proposal_id']; ?>)">Track</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-proposals">
                    <h3>No Proposals Found</h3>
                    <p>You haven't made any loan proposals yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Track Proposal Modal -->
    <div id="trackModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('trackModal')">&times;</span>
            <h2>Proposal Status</h2>
            <div style="margin: 20px 0;">
                <div class="timeline-item">
                    <span class="timeline-icon" style="color: #27ae60;">✓</span>
                    <div class="timeline-content">
                        <h4>Submitted</h4>
                        <div class="timeline-date">December 15, 2024</div>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-icon" style="color: #27ae60;">✓</span>
                    <div class="timeline-content">
                        <h4>Under Review</h4>
                        <div class="timeline-date">December 16, 2024</div>
                    </div>
                </div>
                <div class="timeline-item" style="opacity: 0.5;">
                    <span class="timeline-icon" style="color: #bdc3c7;">⏳</span>
                    <div class="timeline-content">
                        <h4>Decision Pending</h4>
                        <div class="timeline-date">Waiting for borrower response</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function trackProposal(id) {
            document.getElementById('trackModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('trackModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>