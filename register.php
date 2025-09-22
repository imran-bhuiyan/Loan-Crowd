<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? ''); // Optional, not stored yet
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $agree = isset($_POST['agree']);

    if ($name === '') { $errors[] = 'Name is required.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Valid email is required.'; }
    if (strlen($password) < 8) { $errors[] = 'Password must be at least 8 characters.'; }
    if ($password !== $confirm) { $errors[] = 'Passwords do not match.'; }
    if (!$agree) { $errors[] = 'You must agree to the Terms.'; }

    if (!$errors) {
        // Check if email exists
        $stmt = $conn->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email is already registered.';
        }
        $stmt->close();

        if (!$errors) {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            // Insert without specifying role; DB default ('user') applies
            $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?,?,?)');
            $stmt->bind_param('sss', $name, $email, $passwordHash);
            if ($stmt->execute()) {
                $success = true;
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['user_name'] = $name;
                // Do not set role during registration; it will be set on login
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Failed to create account.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
    <div class="navwrap">
        <?php include __DIR__ . '/navbar.php'; ?>
    </div>
    <div class="container register">
        <div class="left"></div>
        <div class="right">
            <h1>Welcome Back</h1>
            <?php if ($errors): ?>
                <div class="error">
                    <?php foreach ($errors as $e) { echo htmlspecialchars($e) . '<br>'; } ?>
                </div>
            <?php endif; ?>
            <form method="post" autocomplete="off">
                <div class="field">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Enter your Name here" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                <div class="field">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your Email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="field">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="Enter your Phone Number" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                <div class="row">
                    <div class="field">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Create a Password" required>
                    </div>
                    <div class="field">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm your Password" required>
                    </div>
                </div>
                <label class="checkbox">
                    <input type="checkbox" name="agree" <?php echo isset($_POST['agree']) ? 'checked' : ''; ?>>
                    <span>I agree to the Terms of Service and Privacy Policy</span>
                </label>
                <button class="btn" type="submit">Create Account</button>
                <p style="font-size:14px;margin-top:10px">Already have an account? <a href="login.php">Sign In</a></p>
            </form>
        </div>
    </div>
</body>
</html>


