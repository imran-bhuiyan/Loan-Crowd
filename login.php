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
    <style>
        body{margin:0;font-family:Arial, sans-serif;background:#f2f4f8;color:#111}
        .container{max-width:1100px;margin:30px auto;background:#fff;box-shadow:0 8px 24px rgba(0,0,0,.08);display:flex}
        .left{flex:1;min-height:520px;background:url('https://images.unsplash.com/photo-1510511459019-5dda7724fd87?q=80&w=1470&auto=format&fit=crop') center/cover no-repeat}
        .right{flex:1;padding:30px 40px}
        h1{margin-top:10px}
        .field{margin:12px 0}
        .field label{display:block;margin-bottom:6px;color:#444}
        .field input{width:100%;padding:12px;border:1px solid #e1e5ee;border-radius:6px;background:#f9fafc}
        .row{display:flex;justify-content:space-between;align-items:center;margin:6px 0 16px}
        .remember{display:flex;align-items:center;gap:8px;font-size:14px;color:#555}
        .btn{width:100%;padding:12px 16px;border:0;border-radius:8px;background:#111;color:#fff;font-weight:bold;cursor:pointer}
        .error{background:#ffe8e8;color:#8b0000;padding:10px 12px;border-radius:6px;margin:10px 0}
        .navwrap{background:#000}
        .secondary{margin-top:10px;display:block;text-align:center;background:#e9edf5;color:#111;padding:10px;border-radius:6px;text-decoration:none}
    </style>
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


