<?php
include 'session.php';
include 'db.php';

$userName = "User";
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $userName = $row['name'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: whitesmoke; color: #333; }

        /* Layout */
        .content-wrapper {
            margin-left: 250px; /* width of sidebar */
            padding: 30px;
            min-height: calc(100vh - 7vh);
        }

        .page-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .welcome {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .card h3 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .card .value {
            font-size: 28px;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .content-wrapper { margin-left: 0; padding: 20px; }
        }
    </style>
    <!-- Font Awesome already loaded in sidebar.php if needed -->
    <?php /* Include sidebar after styles so it can render fixed on the left */ ?>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="page-title">Dashboard</div>

        <div class="welcome">
            Welcome, <?php echo htmlspecialchars($userName); ?>! Here is a quick overview of your account.
        </div>

        <div class="cards">
            <div class="card">
                <h3>Active Loans</h3>
                <div class="value">0</div>
            </div>
            <div class="card">
                <h3>Pending Requests</h3>
                <div class="value">0</div>
            </div>
            <div class="card">
                <h3>Total Contributions</h3>
                <div class="value">$0</div>
            </div>
            <div class="card">
                <h3>Messages</h3>
                <div class="value">0</div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

