<?php
include 'session.php';
include 'db.php';

// Fetch open loan requests from the database
$loan_requests = [];
$query = "SELECT lr.*, u.name as borrower_name, u.rating as borrower_rating 
          FROM loan_requests lr 
          JOIN users u ON lr.borrower_id = u.user_id 
          WHERE lr.status = 'open' 
          ORDER BY lr.created_at DESC";
if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $loan_requests[] = $row;
    }
    $result->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Loan Requests - CrediFlow</title>
    <style>
        * { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: whitesmoke; color: #333; }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            padding-top: 90px; 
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

        /* filter removed */

        .requests-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .request-item {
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

        .request-item:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }

        .request-info {
            flex: 1;
        }

        .request-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .request-details {
            margin-bottom: 15px;
        }

        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .repayment-info {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .borrower-info {
            color: #888;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .request-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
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

        .make-offer-btn {
            background-color: #333;
            color: white;
            border-color: #333;
        }

        .make-offer-btn:hover {
            background-color: #000;
            border-color: #000;
        }

        .no-requests {
            padding: 60px 40px;
            text-align: center;
            color: #666;
            background-color: #fff;
            border-radius: 8px;
        }

        .no-requests h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-open { background: #e3f2fd; color:#1565c0; }
        .status-accepted { background: #f3e5f5; color: #7b1fa2; }
        .status-completed { background: #e8f5e8; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
                padding-top: 90px;
            }

            .page-title-fixed { left: 0; }

            .requests-container {
                grid-template-columns: 1fr;
            }

            
        }
    </style>
</head>
<body>
    <?php include "sidebar.php"; ?>

    <div class="page-title-fixed">
    <i class="fa-solid fa-magnifying-glass" style="color: #1565c0; margin-right:8px;"></i>
    Browse Loan Requests
</div>

    <div class="main-content">

        <div class="requests-container">
            <?php if (!empty($loan_requests)): ?>
                <?php foreach ($loan_requests as $request): ?>
                    <div class="request-item">
                        <div class="request-info">
                            <div class="request-title">
                                <?php echo !empty($request['description']) ? htmlspecialchars($request['description']) : 'Loan Request'; ?>
                            </div>
                            
                            <div class="request-details">
                                <div class="amount">BDT <?php echo number_format($request['amount'], 0); ?></div>
                                <div class="repayment-info">
                                    <?php 
                                        echo ucfirst(str_replace('_', ' ', $request['repayment_type']));
                                        if ($request['repayment_type'] === 'installment') {
                                            echo " • " . $request['duration_months'] . " months";
                                        }
                                    ?>
                                </div>
                            </div>
                            
                            <div class="borrower-info">
                                By <?php echo htmlspecialchars($request['borrower_name']); ?>
                                <?php if (!empty($request['borrower_rating'])): ?>
                                    • Rating: <?php echo number_format($request['borrower_rating'], 1); ?>/5
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="request-actions">
                            <span class="status-badge status-<?php echo $request['status']; ?>">
                                <?php echo $request['status']; ?>
                            </span>
                            <?php if ($request['status'] === 'open'): ?>
                                <a href="make_proposal.php?loan_id=<?php echo $request['loan_id']; ?>" class="btn make-offer-btn">Make Offer</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-requests">
                    <h3>No Requests Found</h3>
                    <p>No open loan requests are currently available.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>