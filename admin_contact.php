<?php
$require_admin = true;
include 'session.php';
include 'db.php';

$message = '';
$error = '';

// Handle mark as done action
if (isset($_GET['action']) && $_GET['action'] === 'mark_done' && isset($_GET['id'])) {
    $message_id = (int)$_GET['id'];
    $stmt = $conn->prepare("UPDATE contact_us SET status = 'completed' WHERE message_id = ?");
    $stmt->bind_param("i", $message_id);
    if ($stmt->execute()) {
        $message = "Message marked as completed successfully.";
    } else {
        $error = "Error updating message status.";
    }
    $stmt->close();
}

// Get contact messages
$messages = [];
$stmt = $conn->prepare("SELECT * FROM contact_us ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
$stmt->close();

// Get statistics
$total_messages = count($messages);
$completed_messages = count(array_filter($messages, function($msg) { return $msg['status'] === 'completed'; }));
$pending_messages = $total_messages - $completed_messages;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Admin Dashboard</title>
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

        /* Contact Us Styles */
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            margin: 0 0 0.5rem 0;
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
        }
        
        .stat-card.pending .number {
            color: #f39c12;
        }
        
        .stat-card.completed .number {
            color: #27ae60;
        }
        
        .messages-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .section-header {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .message-count {
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .messages-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .messages-table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 1px solid #eee;
        }
        
        .messages-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: top;
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            background: #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #666;
        }
        
        .contact-details h4 {
            margin: 0 0 0.25rem 0;
            font-size: 0.9rem;
            color: #333;
        }
        
        .contact-details .email {
            font-size: 0.8rem;
            color: #666;
        }
        
        .message-preview {
            max-width: 300px;
            color: #555;
            line-height: 1.4;
        }
        
        .date-status {
            font-size: 0.8rem;
            color: #666;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 500;
            margin-top: 0.5rem;
        }
        
        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-badge.completed {
            background: #d4edda;
            color: #155724;
        }
        
        .action-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: background 0.2s;
        }
        
        .action-btn:hover {
            background: #218838;
        }
        
        .action-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .empty-state h3 {
            margin-bottom: 0.5rem;
            color: #999;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .content {
                padding: 16px;
                padding-top: 90px;
            }
            
            .page-title-fixed {
                left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .messages-table {
                font-size: 14px;
            }
            
            .messages-table th,
            .messages-table td {
                padding: 0.5rem;
            }
            
            .contact-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .message-preview {
                max-width: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>
        
        <div class="content">
            <div class="page-title-fixed">
                <i class="fa-solid fa-envelope" style="color:#3498db; margin-right:8px;"></i>
                Contact Us
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Messages</h3>
                    <div class="number"><?php echo $total_messages; ?></div>
                </div>
                <div class="stat-card completed">
                    <h3>Completed</h3>
                    <div class="number"><?php echo $completed_messages; ?></div>
                </div>
                <div class="stat-card pending">
                    <h3>Pending</h3>
                    <div class="number"><?php echo $pending_messages; ?></div>
                </div>
            </div>
            
            <div class="messages-section">
                <div class="section-header">
                    <h2 class="section-title">Contact Messages</h2>
                    <span class="message-count"><?php echo $total_messages; ?> Messages</span>
                </div>
                
                <?php if (empty($messages)): ?>
                    <div class="empty-state">
                        <h3>No messages yet</h3>
                        <p>Contact messages from users will appear here.</p>
                    </div>
                <?php else: ?>
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th>CONTACT</th>
                                <th>MESSAGE</th>
                                <th>DATE & STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td>
                                        <div class="contact-info">
                                            <div class="avatar">
                                                <?php echo strtoupper(substr($msg['name'], 0, 1)); ?>
                                            </div>
                                            <div class="contact-details">
                                                <h4><?php echo htmlspecialchars($msg['name']); ?></h4>
                                                <div class="email"><?php echo htmlspecialchars($msg['email']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="message-preview">
                                            <strong><?php echo htmlspecialchars($msg['subject']); ?></strong><br>
                                            <?php echo htmlspecialchars(substr($msg['message'], 0, 100)) . (strlen($msg['message']) > 100 ? '...' : ''); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-status">
                                            <?php echo date('M d, Y \a\t g:i A', strtotime($msg['created_at'])); ?>
                                        </div>
                                        <span class="status-badge <?php echo $msg['status']; ?>">
                                            <?php echo ucfirst($msg['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($msg['status'] === 'pending'): ?>
                                            <a href="?action=mark_done&id=<?php echo $msg['message_id']; ?>" 
                                               class="action-btn" 
                                               onclick="return confirm('Mark this message as completed?')">
                                                Mark Done
                                            </a>
                                        <?php else: ?>
                                            <button class="action-btn" disabled>Completed</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
