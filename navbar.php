<?php
// Start session if not started already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 40px;
    background-color:rgb(26, 25, 25);
    color: #fff;
    font-family: Arial, sans-serif;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-bottom: 1px solid #333;
    position: sticky; /* stays on top */
    top: 0;
    z-index: 1000;
    height: 7vh;
    
}

.navbar-left a { 
    color: #fff;
    text-decoration: none;
    font-size: 26px;
    font-weight: bold;
}

.navbar-right {
    display: flex;
    align-items: center;
    
}

.navbar-right a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
    padding: 8px 16px;
    border-radius: 6px;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.navbar-right a:hover {
    background-color: #333;
    border-color: #555;
    color: #fff;
}
</style>

<nav class="navbar">
    <div class="navbar-left">
        <a href="index.php">LoanPlatform</a>
    </div>
    <div class="navbar-right">

            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>
        
    </div>
</nav>
