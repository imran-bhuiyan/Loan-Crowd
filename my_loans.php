<?php
include 'session.php';
include 'db.php';

$borrower_id = (int) $_SESSION['user_id'];

// Fetch current user's loan requests with proposal count
$loans = [];
$query = "SELECT lr.*, 
                 (SELECT COUNT(*) FROM loan_proposals lp WHERE lp.loan_id = lr.loan_id) AS proposals_count
          FROM loan_requests lr
          WHERE lr.borrower_id = ?
          ORDER BY lr.created_at DESC";

if ($stmt = $conn->prepare($query)) {
    $stmt->bind_param("i", $borrower_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $loans[] = $row;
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
    <title>My Loans - CrediFlow</title>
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

        .loans-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .loan-item {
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

        .loan-item:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.15); }

        .loan-info { flex: 1; }

        .loan-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .loan-details { margin-bottom: 15px; }

        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .repayment-info { color: #666; font-size: 14px; margin-bottom: 5px; }
        .meta { color: #888; font-size: 13px; }

        .loan-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-open { background: #e3f2fd; color: #1565c0; }
        .status-accepted { background: #f3e5f5; color: #7b1fa2; }
        .status-completed { background: #e8f5e8; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }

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
        .btn:hover { background-color: #f5f5f5; border-color: #333; }
        .btn-primary { background-color: #333; color: #fff; border-color: #333; }
        .btn-primary:hover { background-color: #000; border-color: #000; }

        .make-offer-btn { background-color: #333; color: #fff; border-color: #333; }
        .make-offer-btn:hover { background-color: #000; border-color: #000; }

        .no-loans {
            padding: 60px 40px;
            text-align: center;
            color: #666;
            background-color: #fff;
            border-radius: 8px;
        }
        .no-loans h3 { font-size: 18px; margin-bottom: 8px; color: #333; }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; padding-top: 90px; }
            .page-title-fixed { left: 0; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="page-title-fixed">
        <i class="fa-solid fa-receipt" style="color:#3498db; margin-right:8px;"></i>
        My Loans
    </div>

    <div class="main-content">
        <div class="loans-container">
            <?php if (!empty($loans)): ?>
                <?php foreach ($loans as $loan): ?>
                    <div class="loan-item">
                        <div class="loan-info">
                            <div class="loan-title">
                                <?php echo !empty($loan['description']) ? htmlspecialchars($loan['description']) : 'Loan Request'; ?>
                            </div>

                            <div class="loan-details">
                                <div class="amount">BDT <?php echo number_format($loan['amount'], 0); ?></div>
                                <div class="repayment-info">
                                    <?php 
                                        echo ucfirst(str_replace('_', ' ', $loan['repayment_type']));
                                        if ($loan['repayment_type'] === 'installment') {
                                            echo " • " . (int)$loan['duration_months'] . " months";
                                        }
                                    ?>
                                </div>
                                <div class="meta">
                                    <?php echo date('M d, Y', strtotime($loan['created_at'] ?? 'now')); ?>
                                    <?php if (!empty($loan['proposals_count'])): ?>
                                        • Offers: <?php echo (int)$loan['proposals_count']; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="loan-actions">
                            <span class="status-badge status-<?php echo $loan['status']; ?>"><?php echo ucfirst($loan['status']); ?></span>
                            <div style="display:flex; gap:10px;">
                                <?php if (!empty($loan['proposals_count'])): ?>
                                    <a class="btn make-offer-btn" href="loan_proposals.php?loan_id=<?php echo $loan['loan_id']; ?>">View Proposals</a>
                                <?php endif; ?>
                                <?php if ($loan['status'] === 'accepted'): ?>
                                    <a class="btn btn-primary" href="track_loan.php?loan_id=<?php echo $loan['loan_id']; ?>">Track</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-loans">
                    <h3>No Loans Yet</h3>
                    <p>You haven't created any loan requests. Create one to get offers.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

