<?php

session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Get user information
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Validation
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email already exists (except current user)
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->fetch_assoc()) {
            $error = 'Email address is already in use by another account.';
        } else {
            // Update user information
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
            $stmt->bind_param("ssi", $name, $email, $user_id);
            
            if ($stmt->execute()) {
                $message = 'Profile updated successfully!';
                // Refresh user data
                $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
            } else {
                $error = 'Failed to update profile. Please try again.';
            }
        }
    }
}

// Get user's rating
$stmt = $conn->prepare("SELECT AVG(score) as avg_rating, COUNT(*) as total_reviews FROM ratings WHERE ratee_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$rating_data = $result->fetch_assoc();
$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$total_reviews = $rating_data['total_reviews'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - CrediFlow</title>
    <link rel="stylesheet" href="profile.css">
    <style>
        * { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: whitesmoke; color: #333; }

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

        .main-content {
            margin-left: 250px;
            padding: 30px;
            padding-top: 90px; /* space for fixed header */
            min-height: 100vh;
        }

        .profile-container { max-width: 1000px; margin: 0 auto; }
        .profile-header { margin-bottom: 20px; }
        .profile-title h1 { font-size: 22px; margin-bottom: 6px; }
        .profile-title p { color: #666; font-size: 14px; }

        .profile-content { display: grid; grid-template-columns: 280px 1fr; gap: 20px; }
        .profile-sidebar { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; }
        .form-container { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; }

        .user-avatar {
            width: 64px; height: 64px; border-radius: 50%;
            background: #333; color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 24px; margin-bottom: 12px;
        }
        .user-info h3 { margin: 0 0 6px 0; }
        .user-since { color: #777; font-size: 12px; margin-bottom: 10px; }
        .user-rating { display: flex; align-items: center; gap: 10px; }
        .rating-score { font-weight: bold; }
        .stars .star { color: #f1c40f; }
        .stars .empty { color: #ddd; }

        .profile-tabs { display: flex; gap: 8px; margin-bottom: 16px; }
        .profile-tabs .tab-btn { text-decoration: none; color: #333; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; background: #fff; font-size: 14px; }
        .profile-tabs .tab-btn.active { background: #333; color: #fff; border-color: #333; }

        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: bold; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; box-sizing: border-box; }
        .btn-update { background: #333; color: #fff; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-update:hover { background: #000; }

        .alert { padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 14px; }
        .alert-success { background: #e8f5e8; color: #2e7d32; border: 1px solid #c3e6cb; }
        .alert-danger { background: #ffebee; color: #c62828; border: 1px solid #f5c6cb; }

        @media (max-width: 768px) {
            .page-title-fixed { left: 0; }
            .main-content { margin-left: 0; padding: 20px; padding-top: 90px; }
            .profile-content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="page-title-fixed">
        <i class="fa-solid fa-user" style="color:#3498db; margin-right:8px;"></i>
        Profile Settings
    </div>

    <div class="main-content">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-title">
                    <h1>Profile Settings</h1>
                    <p>Manage your personal information and account settings</p>
                </div>
            </div>

            <div class="profile-content">
                <div class="profile-sidebar">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                        <div class="user-since">
                            Member since <?php echo date('M Y', strtotime($user['created_at'])); ?>
                        </div>
                        <div class="user-rating">
                            <div class="rating-score"><?php echo $avg_rating; ?>/5</div>
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= $avg_rating ? '' : 'empty'; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <div class="reviews-count">(<?php echo $total_reviews; ?> reviews)</div>
                        </div>
                    </div>
                </div>

                <div>
                    <!-- Tabs -->
                    <div class="profile-tabs">
                        <a href="profile.php" class="tab-btn active">Personal Info</a>
                        <a href="profile-ratings.php" class="tab-btn">Ratings & Review</a>
                        <a href="profile-security.php" class="tab-btn">Security</a>
                    </div>

                    <!-- Form -->
                    <div class="form-container">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>

                            <button type="submit" name="update_profile" class="btn-update">
                                Update Profile
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (!name || !email) {
                e.preventDefault();
                alert('Name and email are required fields.');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return;
            }
        });
    </script>
</body>
</html>