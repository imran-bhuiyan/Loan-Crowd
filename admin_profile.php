<?php
$require_admin = true;
include 'session.php';
include 'db.php';

$errors = [];
$success = false;

// Get current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    
    // Validation
    if (empty($old_password)) {
        $errors[] = 'Old password is required.';
    }
    if (empty($new_password)) {
        $errors[] = 'New password is required.';
    }
    if (strlen($new_password) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }
    if ($new_password !== $confirm_password) {
        $errors[] = 'New password and confirm password do not match.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    // Verify old password
    if (!$errors && !password_verify($old_password, $user['password'])) {
        $errors[] = 'Old password is incorrect.';
    }
    
    if (!$errors) {
        // Update password and email
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $password_hash, $email, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $success = true;
            // Update session email
            $_SESSION['user_email'] = $email;
            // Refresh user data
            $user['email'] = $email;
        } else {
            $errors[] = 'Failed to update profile.';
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
    <title>Admin Profile</title>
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

        /* Profile Styles */
        
        .profile-form {
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Shrink the panel/container background */
        .panel {
            max-width: 500px;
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
        
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e1e5ee;
            border-radius: 8px;
            background: #f9fafc;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #333;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        }
        
        .form-group input[type="password"] {
            letter-spacing: 2px;
        }
        
        .save-btn {
            width: 100%;
            background: #000;
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
        }
        
        .save-btn:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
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
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .content {
                padding: 16px;
                padding-top: 90px;
            }
            
            .page-title-fixed {
                left: 0;
            }
            
            .profile-form {
                max-width: 100%;
                padding: 0 10px;
            }
            
            .form-group input {
                padding: 10px 12px;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .save-btn {
                padding: 12px 16px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>

        <main class="content">
            <div class="page-title-fixed">
                <i class="fa-solid fa-user-cog" style="color:#3498db; margin-right:8px;"></i>
                Manage Profile
            </div>
            
            <div class="panel">

                <?php if ($success): ?>
                    <div class="success-message">
                        Profile updated successfully!
                    </div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="old_password">Old password</label>
                        <input type="password" id="old_password" name="old_password" placeholder="Enter your old password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New password</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Enter your new password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your Password" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <button type="submit" class="save-btn">Save Changes</button>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.profile-form');
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            
            // Real-time password confirmation validation
            confirmPassword.addEventListener('input', function() {
                if (this.value !== newPassword.value) {
                    this.setCustomValidity('Passwords do not match');
                } else {
                    this.setCustomValidity('');
                }
            });
            
            newPassword.addEventListener('input', function() {
                if (confirmPassword.value && this.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity('Passwords do not match');
                } else {
                    confirmPassword.setCustomValidity('');
                }
            });
        });
    </script>
</body>
</html>
