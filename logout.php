<?php
// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_unset();
session_destroy();

// Redirect to home page
header('Location: index.php');
exit();
?>
