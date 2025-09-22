<?php
session_start();
require_once __DIR__ . '/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Enter a valid email.'; }
    if ($password === '') { $errors[] = 'Password is required.'; }

    if (!$errors) {
        $stmt = $conn->prepare('SELECT user_id, name, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && $user['password'] && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int)$user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $redirect = ($user['role'] === 'admin') ? 'admin_dashboard.php' : 'dashboard.php';
            header('Location: ' . $redirect);
            exit;
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
    <div class="navwrap">
        <?php include __DIR__ . '/navbar.php'; ?>
    </div>
    <div class="container">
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
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter your Email here" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your Password" required>
                </div>
                <div class="row">
                    <label class="remember">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#" style="font-size:14px">Forgot password?</a>
                </div>
                <button class="btn" type="submit">Sign In</button>
            </form>
            <a class="secondary" href="register.php">Don't have an account? Sign Up</a>
        </div>
    </div>
</body>
</html>


