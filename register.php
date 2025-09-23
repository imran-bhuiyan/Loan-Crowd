<?php
session_start();
include 'db.php'; // make sure this file connects $conn to your DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, google_id, role, rating) 
                                    VALUES (?, ?, ?, NULL, 'user', 0)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id; // store only user_id
                header("Location: sidebar.php");
                exit;
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: whitesmoke; }
        .parent_div { display: flex; margin-top: 10vh; margin-left: 20vw; }
        .left_div {
            height: 70vh; width: 30vw;
            background: url("hero-image.jpg") no-repeat center center;
            background-size: cover; color: white;
        }
        .overlay_text {
            margin-top: 27vh; margin-left: 5vw;
            font-size: 22px; font-weight: bold;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
        }
        .right_div {
            height: 70vh; width: 30vw;
            background-color: #fff; display: flex;
            justify-content: center; align-items: center;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        .register_box { width: 80%; }
        .register_box h2 {
            text-align: center; margin-bottom: 40px; font-size: 30px;
        }
        .register_box input {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        .register_box button {
            width: 100%; padding: 10px; margin: 10px 0;
            background-color: black; color: white;
            border: none; border-radius: 10px; cursor: pointer;
        }
        .register_box button:hover { background-color: #333; }
        .register_box .link { text-align: center; margin-top: 10px; }
        .register_box .link a { text-decoration: none; color: blue; font-size: 14px; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="parent_div">
        <div class="left_div">
            <div class="overlay_text">
                Join Us <br> Create Your Account Today
            </div>
        </div>
        <div class="right_div">
            <div class="register_box">
                <h2>Register</h2>

                <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

                <form method="POST">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="password" name="confirm_password" placeholder="Re-enter Password" required>
                    <button type="submit">Sign Up</button>
                    <button type="button" style="background-color: #db4437;">Sign Up with Google</button>
                </form>
                <div class="link">
                    <a href="login.php">Already have an account? Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
