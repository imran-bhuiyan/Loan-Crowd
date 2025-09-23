<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: login.php');
    exit;
}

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
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/campaign.css">
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>

        <main class="content">
            <div class="panel">
                <div class="campaign-header">
                    <h2>Create New Campaign</h2>
                    <p>Set up a new fundraising campaign</p>
                </div>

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
