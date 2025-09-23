
<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if not logged in
    header("Location: login.php");
    exit();
}

// Optional admin check - if $require_admin is set to true
if (isset($require_admin) && $require_admin === true) {
    if (($_SESSION['role'] ?? 'user') !== 'admin') {
        header("Location: login.php");
        exit();
    }
}
?>
