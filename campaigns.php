<?php
session_start();
include 'db.php';

// Get all active campaigns
$stmt = $conn->prepare("
    SELECT c.*, u.name as creator_name 
    FROM campaigns c 
    LEFT JOIN users u ON c.admin_id = u.user_id 
    WHERE c.status = 'active' 
    ORDER BY c.created_at DESC
");
$stmt->execute();
$campaigns = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get total raised amount for each campaign
foreach ($campaigns as &$campaign) {
    $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total_raised FROM contributions WHERE campaign_id = ?");
    $stmt->bind_param("i", $campaign['campaign_id']);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $campaign['raised_amount'] = $result['total_raised'] ?? 0;
    $campaign['progress_percentage'] = $campaign['goal_amount'] > 0 ? 
        min(100, ($campaign['raised_amount'] / $campaign['goal_amount']) * 100) : 0;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaigns - LoanCrowd</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/campaign.css">
    <style>
        .campaigns-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .campaign-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e1e5ee;
        }
        
        .campaign-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }
        
        .campaign-title {
            font-size: 1.3em;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .campaign-description {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .campaign-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
            color: #666;
        }
        
        .campaign-creator {
            font-weight: 500;
        }
        
        .campaign-deadline {
            color: #e74c3c;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #ecf0f1;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #27ae60, #2ecc71);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .campaign-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .amount-raised {
            font-size: 1.2em;
            font-weight: 600;
            color: #27ae60;
        }
        
        .goal-amount {
            color: #666;
            font-size: 14px;
        }
        
        .progress-percentage {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }
        
        .campaign-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-contribute {
            flex: 1;
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s ease;
        }
        
        .btn-contribute:hover {
            background: #2980b9;
            text-decoration: none;
            color: white;
        }
        
        .btn-view {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s ease;
        }
        
        .btn-view:hover {
            background: #7f8c8d;
            text-decoration: none;
            color: white;
        }
        
        .no-campaigns {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-campaigns h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'user_sidebar.php'; ?>

        <main class="content">
            <div class="panel">
                <div class="campaign-header">
                    <h2>Active Campaigns</h2>
                    <p>Support these fundraising campaigns</p>
                </div>

                <?php if (empty($campaigns)): ?>
                    <div class="no-campaigns">
                        <h3>No Active Campaigns</h3>
                        <p>There are currently no active campaigns. Check back later!</p>
                    </div>
                <?php else: ?>
                    <div class="campaigns-grid">
                        <?php foreach ($campaigns as $campaign): ?>
                            <div class="campaign-card">
                                <div class="campaign-title"><?php echo htmlspecialchars($campaign['title']); ?></div>
                                
                                <div class="campaign-description">
                                    <?php echo htmlspecialchars($campaign['description']); ?>
                                </div>
                                
                                <div class="campaign-meta">
                                    <span class="campaign-creator">By <?php echo htmlspecialchars($campaign['creator_name'] ?? 'Unknown'); ?></span>
                                    <span class="campaign-deadline">Deadline: <?php echo date('M j, Y', strtotime($campaign['deadline'])); ?></span>
                                </div>
                                
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $campaign['progress_percentage']; ?>%"></div>
                                </div>
                                
                                <div class="campaign-stats">
                                    <div>
                                        <div class="amount-raised">৳<?php echo number_format($campaign['raised_amount']); ?></div>
                                        <div class="goal-amount">raised of ৳<?php echo number_format($campaign['goal_amount']); ?></div>
                                    </div>
                                    <div class="progress-percentage"><?php echo round($campaign['progress_percentage']); ?>%</div>
                                </div>
                                
                                <div class="campaign-actions">
                                    <a href="#" class="btn-contribute">Contribute</a>
                                    <a href="#" class="btn-view">View Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
