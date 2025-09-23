<?php
$require_admin = true;
include 'session.php';
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Base CSS - Common styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        /* Admin Dashboard Layout */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #6f8391;
            color: #111;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Main Content */
        .content {
            flex: 1;
            background: #f2f4f8;
            padding: 24px;
            padding-top: 90px;
        }

        .panel {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            padding: 20px;
        }

        /* Fixed Page Title */
        .page-title-fixed {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            z-index: 200;
            font-size: 28px;
            font-weight: bold;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 10px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(0,0,0,.06);
            padding: 16px;
            border: 1px solid #e1e5ee;
        }

        .charts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 16px;
        }

        .chart {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(0,0,0,.06);
            height: 280px;
            padding: 16px;
            border: 1px solid #e1e5ee;
        }

        .k {
            color: #6b7785;
            font-size: 13px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .layout {
                flex-direction: column;
            }
            
            .content {
                padding: 16px;
                padding-top: 90px;
            }
            
            .page-title-fixed {
                left: 0;
            }
            
            .cards {
                grid-template-columns: 1fr;
            }
            
            .charts {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'admin_sidebar.php'; ?>

        <main class="content">
            <div class="page-title-fixed">
                <i class="fa-solid fa-chart-line" style="color:#3498db; margin-right:8px;"></i>
                Admin Dashboard
            </div>
            
            <div class="panel">
                <div class="k" style="margin-top: 0;">User Activity & Performance</div>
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


