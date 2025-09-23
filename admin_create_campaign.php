<?php
$require_admin = true;
include 'session.php';
include 'db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $goal_amount = $_POST['goal_amount'] ?? 0;
    $deadline = $_POST['deadline'] ?? '';
    
    // Validation
    if (empty($title)) {
        $errors[] = 'Campaign title is required.';
    }
    if (empty($description)) {
        $errors[] = 'Campaign description is required.';
    }
    if (!is_numeric($goal_amount) || $goal_amount <= 0) {
        $errors[] = 'Please enter a valid goal amount.';
    }
    if (empty($deadline)) {
        $errors[] = 'Campaign deadline is required.';
    }
    
    if (!$errors) {
        // Insert campaign using existing campaigns table
        $stmt = $conn->prepare("INSERT INTO campaigns (admin_id, title, description, goal_amount, deadline, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("issds", $_SESSION['user_id'], $title, $description, $goal_amount, $deadline);
        
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = 'Failed to create campaign.';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Campaign - Admin</title>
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

        /* Campaign Creation Styles */

        .campaign-form {
            max-width: 600px;
            margin: 0 auto;
        }

        /* Shrink the panel/container background */
        .panel {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e1e5ee;
            border-radius: 8px;
            background: #f9fafc;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8e44ad;
            background: white;
            box-shadow: 0 0 0 3px rgba(142, 68, 173, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input[type="number"] {
            appearance: textfield;
            -moz-appearance: textfield;
        }

        .form-group input[type="number"]::-webkit-outer-spin-button,
        .form-group input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .create-btn {
            flex: 1;
            background: #27ae60;
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            height: 52px;
            box-sizing: border-box;
        }

        .create-btn:hover {
            background: #229954;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .btn-icon {
            background: white;
            color: #27ae60;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #c3e6cb;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #f5c6cb;
        }

        .error-message p {
            margin: 0;
        }

        .error-message p:not(:last-child) {
            margin-bottom: 5px;
        }

        /* Form validation styles */
        .form-group input:invalid {
            border-color: #e74c3c;
        }

        .form-group input:valid {
            border-color: #27ae60;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .layout {
                flex-direction: column;
            }
            
            .content {
                padding: 16px;
                padding-top: 90px;
            }
            
            .page-title-fixed {
                left: 0;
            }
            
            .campaign-form {
                max-width: 100%;
                padding: 0 10px;
            }
            
            .form-group input,
            .form-group textarea {
                padding: 10px 12px;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .create-btn {
                padding: 12px 16px;
                font-size: 14px;
            }
        }

        /* Animation for form submission */
        .campaign-form.submitting .create-btn {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .campaign-form.submitting .create-btn .btn-icon {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-cancel {
            padding: 15px 20px;
            border: 2px solid #95a5a6;
            border-radius: 8px;
            background: transparent;
            color: #95a5a6;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            flex: 1;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
        }

        .btn-cancel:hover {
            background: #95a5a6;
            color: white;
            text-decoration: none;
        }

        /* Select dropdown styling */
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e1e5ee;
            border-radius: 8px;
            background: #f9fafc;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            cursor: pointer;
        }

        .form-group select:focus {
            outline: none;
            border-color: #8e44ad;
            background: white;
            box-shadow: 0 0 0 3px rgba(142, 68, 173, 0.1);
        }

        /* Responsive form actions */
        @media (max-width: 768px) {
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>

        <main class="content">
            <div class="page-title-fixed">
                <i class="fa-solid fa-bullhorn" style="color:#3498db; margin-right:8px;"></i>
                Create New Campaign
            </div>
            
            <div class="panel">

                <?php if ($success): ?>
                    <div class="success-message">
                        Campaign created successfully!
                    </div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="campaign-form">
                    <div class="form-group">
                        <label for="title">Campaign Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter campaign title." value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Campaign Description</label>
                        <textarea id="description" name="description" placeholder="Describe your campaign goals and purpose." required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="goal_amount">Goal Amount (৳)</label>
                        <input type="number" id="goal_amount" name="goal_amount" placeholder="Enter goal amount." min="1" step="0.01" value="<?php echo htmlspecialchars($_POST['goal_amount'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="deadline">Campaign Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="<?php echo htmlspecialchars($_POST['deadline'] ?? ''); ?>" required>
                    </div>


                    <button type="submit" class="create-btn">
                        <!-- <span class="btn-icon">+</span> -->
                        Create Campaign
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
