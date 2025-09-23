<?php
$require_admin = true;
include 'session.php';
include 'db.php';

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $campaign_id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM campaigns WHERE campaign_id = ?");
    $stmt->bind_param("i", $campaign_id);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_manage_campaign.php');
    exit;
}

// Handle status update
if (isset($_POST['update_status'])) {
    $campaign_id = (int)$_POST['campaign_id'];
    $new_status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE campaigns SET status = ? WHERE campaign_id = ?");
    $stmt->bind_param("si", $new_status, $campaign_id);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_manage_campaign.php');
    exit;
}

// Get all campaigns with creator information
$stmt = $conn->prepare("
    SELECT c.*, u.name as creator_name 
    FROM campaigns c 
    LEFT JOIN users u ON c.admin_id = u.user_id 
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
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Campaign - Admin</title>
    <style>
        /* Base CSS - Common styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        /* Admin Dashboard Layout */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #6f8391;
            color: #111;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Main Content */
        .content {
            flex: 1;
            background: #f2f4f8;
            padding: 24px;
            padding-top: 90px;
        }

        .panel {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            padding: 20px;
        }

        /* Fixed Page Title */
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

        /* Manage Campaign Styles */
        
        .campaigns-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .campaigns-table th,
        .campaigns-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e1e5ee;
        }
        
        .campaigns-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .campaigns-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .campaign-title {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-active {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-failed {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-edit {
            background: #3498db;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit:hover {
            background: #2980b9;
            text-decoration: none;
            color: white;
        }
        
        .btn-view {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view:hover {
            background: #7f8c8d;
            text-decoration: none;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-delete:hover {
            background: #c0392b;
            text-decoration: none;
            color: white;
        }
        
        .amount-cell {
            font-weight: 600;
        }
        
        .amount-goal {
            color: #666;
        }
        
        .amount-raised {
            color: #27ae60;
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
        
        /* Status dropdown for quick editing */
        .status-select {
            border: none;
            background: transparent;
            font-size: 12px;
            padding: 4px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .status-select:focus {
            outline: none;
            background: white;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.3);
        }
        
        /* Responsive table */
        @media (max-width: 768px) {
            .content {
                padding: 16px;
                padding-top: 90px;
            }
            
            .page-title-fixed {
                left: 0;
            }
            
            .campaigns-table {
                font-size: 14px;
            }
            
            .campaigns-table th,
            .campaigns-table td {
                padding: 10px 8px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }
            
            .btn-edit, .btn-view, .btn-delete {
                font-size: 11px;
                padding: 4px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>

        <main class="content">
            <div class="page-title-fixed">
                <i class="fa-solid fa-cogs" style="color:#3498db; margin-right:8px;"></i>
                Manage Campaign
            </div>
            
            <div class="panel">

                <?php if (empty($campaigns)): ?>
                    <div class="no-campaigns">
                        <h3>No Campaigns Found</h3>
                        <p>There are currently no campaigns to manage.</p>
                        <a href="admin_create_campaign.php" class="btn-edit" style="margin-top: 15px;">Create New Campaign</a>
                    </div>
                <?php else: ?>
                    <table class="campaigns-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Goal Amount</th>
                                <th>Current Amount</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($campaigns as $campaign): ?>
                                <tr>
                                    <td>
                                        <div class="campaign-title"><?php echo htmlspecialchars($campaign['title']); ?></div>
                                    </td>
                                    <td>
                                        <div class="amount-cell amount-goal"><?php echo number_format($campaign['goal_amount'], 2); ?></div>
                                    </td>
                                    <td>
                                        <div class="amount-cell amount-raised"><?php echo number_format($campaign['raised_amount'], 2); ?></div>
                                    </td>
                                    <td>
                                        <div><?php echo $campaign['deadline']; ?></div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $campaign['status']; ?>">
                                            <?php 
                                            echo ucfirst($campaign['status'] === 'active' ? 'Active' : $campaign['status']); 
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="admin_edit_campaign.php?id=<?php echo $campaign['campaign_id']; ?>" class="btn-edit">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
