<?php
// File: profile-security.php (Updated - CSS removed)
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

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All password fields are required.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New password and confirmation do not match.';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters long.';
    } else {
        // Check if old password is correct
        if (password_verify($old_password, $user['password'])) {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $stmt->bind_param("si", $hashed_password, $user_id);
            
            if ($stmt->execute()) {
                $message = 'Password updated successfully!';
            } else {
                $error = 'Failed to update password. Please try again.';
            }
        } else {
            $error = 'Current password is incorrect.';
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
    <title>Security Settings - LoanCrowd</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-title">
                    <h1>Security Settings</h1>
                    <p>Keep your account secure with these settings</p>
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
                        <a href="profile.php" class="tab-btn">Personal Info</a>
                        <a href="profile-ratings.php" class="tab-btn">Ratings & Review</a>
                        <a href="profile-security.php" class="tab-btn active">Security</a>
                    </div>

                    <div class="security-section">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <!-- Two-Factor Authentication -->
                        <div class="security-card">
                            <h3>🔒 Two-Factor Authentication</h3>
                            <div class="security-info">
                                <span>2FA Status</span>
                                <span class="security-status status-disabled">Disabled</span>
                            </div>
                            <p>Enable two-factor authentication to add an extra layer of security to your account.</p>
                            <button class="btn-update" style="width: auto; padding: 8px 20px;">Enable 2FA</button>
                        </div>

                        <!-- Password Management -->
                        <div class="security-card">
                            <h3>🔑 Change Password</h3>
                            <p>Update your password regularly to keep your account secure.</p>
                            
                            <form id="passwordForm" method="POST" action="" class="password-section">
                                <div class="form-group">
                                    <label for="old_password">Current Password</label>
                                    <input type="password" id="old_password" name="old_password" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                                    <div class="password-strength" id="passwordStrength">
                                        <div class="strength-bar" id="strengthBar"></div>
                                        <div class="strength-text" id="strengthText"></div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="confirm_password">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                                    <div id="matchStatus"></div>
                                </div>
                                
                                <button type="submit" name="change_password" class="btn-update">
                                    Update Password
                                </button>
                            </form>
                        </div>

                        <!-- Security Tips -->
                        <div class="security-card">
                            <div class="security-tips">
                                <h4>💡 Security Tips</h4>
                                <ul>
                                    <li>Use a strong, unique password for this account</li>
                                    <li>Enable two-factor authentication</li>
                                    <li>Never share your password with anyone</li>
                                    <li>Monitor your account activity regularly</li>
                                    <li>Update your password if you suspect compromise</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password strength checker
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength += 1;
            if (/[a-z]/.test(password)) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/[0-9]/.test(password)) strength += 1;
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;
            
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            const passwordStrength = document.getElementById('passwordStrength');
            
            if (password.length === 0) {
                passwordStrength.classList.remove('show');
                return;
            }
            
            passwordStrength.classList.add('show');
            
            if (strength <= 2) {
                strengthBar.className = 'strength-bar strength-weak';
                strengthText.textContent = 'Weak';
                strengthText.className = 'strength-text text-weak';
            } else if (strength <= 3) {
                strengthBar.className = 'strength-bar strength-medium';
                strengthText.textContent = 'Medium';
                strengthText.className = 'strength-text text-medium';
            } else {
                strengthBar.className = 'strength-bar strength-strong';
                strengthText.textContent = 'Strong';
                strengthText.className = 'strength-text text-strong';
            }
        }
        
        // Password match checker
        function checkPasswordMatch() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchStatus = document.getElementById('matchStatus');
            
            if (confirmPassword.length === 0) {
                matchStatus.textContent = '';
                return;
            }
            
            if (newPassword === confirmPassword) {
                matchStatus.textContent = '✓ Passwords match';
                matchStatus.style.color = '#27ae60';
            } else {
                matchStatus.textContent = '✗ Passwords do not match';
                matchStatus.style.color = '#e74c3c';
            }
        }
        
        // Event listeners
        document.getElementById('new_password').addEventListener('input', function() {
            checkPasswordStrength(this.value);
            checkPasswordMatch();
        });
        
        document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);
        
        // Form validation
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword.length < 6) {
                e.preventDefault();
                alert('New password must be at least 6 characters long.');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('New password and confirmation do not match.');
                return;
            }
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>