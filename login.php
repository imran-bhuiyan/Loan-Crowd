<?php
session_start();
include 'navbar.php';
include 'db.php';

$message = '';

// Normal login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT user_id, password, role FROM users WHERE email='$email' LIMIT 1");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($user['password'] && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role']; // Store the role in session

            // Role-based redirection
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $message = "Invalid credentials!";
        }
    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Project</title>
<style>
    * { margin:0; padding:0; font-family: Arial, sans-serif; }
    body { background-color: whitesmoke; }
    .parent_div { display: flex; margin-top: 10vh; margin-left: 20vw; }
    .left_div { height: 70vh; width: 30vw; background: url("hero-image.jpg") no-repeat center center; background-size: cover; }
    .overlay_text { color: white; font-size: 24px; padding: 20px; }
    .right_div { height: 70vh; width: 30vw; background-color: #fff; display: flex; justify-content: center; align-items: center; box-shadow: 0px 0px 10px rgba(0,0,0,0.2); }
    .login_box { width: 80%; }
    .login_box h2 { text-align: center; margin-bottom: 40px; font-size: 30px; }
    .login_box input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
    .login_box button { width: 100%; padding: 10px; margin: 10px 0; background-color: black; color: white; border: none; border-radius: 10px; cursor: pointer; }
    .login_box button:hover { background-color: #333; }
    .login_box .link { text-align: center; margin-top: 10px; }
    .login_box .link a { text-decoration: none; color: blue; font-size: 14px; }
    .message { color: red; text-align: center; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="parent_div">
    <div class="left_div">
        <div class="overlay_text">
            Welcome Back <br> Manage Your Account Easily
        </div>
    </div>
    <div class="right_div">
        <div class="login_box">
            <h2>Login</h2>
            <?php if($message) echo "<div class='message'>$message</div>"; ?>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
            <form action="google-login.php" method="GET">
                <button type="submit" style="background-color: #db4437;">Login with Google</button>
            </form>
            <div class="link">
                <a href="#">Forgot password?</a><br>
                <a href="register.php">Don’t have an account? Sign up</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
