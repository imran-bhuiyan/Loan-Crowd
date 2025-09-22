<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body{margin:0;font-family:Arial, sans-serif;background:#6f8391;color:#111}
        .layout{display:flex;min-height:100vh}
        .sidebar{width:220px;background:#0e141a;color:#fff;display:flex;flex-direction:column}
        .sidebar .brand{padding:16px 18px;border-bottom:1px solid rgba(255,255,255,.08);font-weight:bold}
        .sidebar .user{display:flex;align-items:center;gap:10px;padding:12px 16px;color:#c9d4df}
        .menu{flex:1;padding:8px}
        .menu a{display:flex;align-items:center;gap:10px;color:#c9d4df;text-decoration:none;padding:10px 12px;border-radius:8px;margin:4px 6px}
        .menu a.active,.menu a:hover{background:#24313d;color:#fff}
        .bottom{padding:12px 16px;border-top:1px solid rgba(255,255,255,.08)}
        .content{flex:1;background:#f2f4f8;padding:24px}
        .panel{background:#fff;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.08);padding:20px}
        .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:10px}
        .card{background:#fff;border-radius:10px;box-shadow:0 6px 16px rgba(0,0,0,.06);padding:16px}
        .charts{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px}
        .chart{background:#fff;border-radius:10px;box-shadow:0 6px 16px rgba(0,0,0,.06);height:280px;padding:16px}
        .k{color:#6b7785;font-size:13px}
    </style>
    </head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">Admin Dashboard</div>
            <div class="user">👤 <span><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></span></div>
            <nav class="menu">
                <a class="active" href="#">Dashboard</a>
                <a href="#">Create Campaign</a>
                <a href="#">Manage Campaign</a>
                <a href="#">Contact Us</a>
                <a href="#">Profile</a>
            </nav>
            <div class="bottom">
                <a href="logout.php" style="color:#c9d4df;text-decoration:none">⎋ Logout</a>
            </div>
        </aside>

        <main class="content">
            <div class="panel">
                <h2 style="margin:0">Admin Dashboard Overview</h2>
                <div class="k">User Activity & Performance</div>
                <div class="cards">
                    <div class="card">
                        <div class="k">Total User</div>
                        <div style="font-size:26px;font-weight:bold">30</div>
                    </div>
                    <div class="card">
                        <div class="k">Total Contract</div>
                        <div style="font-size:26px;font-weight:bold">35</div>
                    </div>
                    <div class="card">
                        <div class="k">Total Transaction</div>
                        <div style="font-size:26px;font-weight:bold">BDT 12000</div>
                    </div>
                </div>
                <div class="charts">
                    <div class="chart">
                        <div class="k">Loan Activity</div>
                    </div>
                    <div class="chart">
                        <div class="k">Lending Activity</div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>


