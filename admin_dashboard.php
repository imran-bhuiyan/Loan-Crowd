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
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>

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


