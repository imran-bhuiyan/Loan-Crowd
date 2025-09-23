<?php
include 'session.php';
include 'db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $borrower_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
    $amount = isset($_POST['amount']) ? trim($_POST['amount']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $repayment_type = isset($_POST['repayment_type']) ? $_POST['repayment_type'] : 'installment';
    $duration_months = isset($_POST['duration_months']) ? (int) $_POST['duration_months'] : 0;

    if ($amount === '' || !is_numeric($amount) || $amount <= 0) {
        $error = 'Please enter a valid amount.';
    } elseif ($repayment_type !== 'lump_sum' && $repayment_type !== 'installment') {
        $error = 'Invalid repayment type.';
    } elseif ($repayment_type === 'installment' && ($duration_months <= 0 || $duration_months > 120)) {
        $error = 'Please enter a valid duration (1-120 months).';
    } elseif ($borrower_id <= 0) {
        $error = 'Invalid session. Please log in again.';
    } else {
        // Ensure the borrower exists to satisfy the foreign key constraint
        $checkUser = $conn->prepare("SELECT 1 FROM users WHERE user_id = ? LIMIT 1");
        if ($checkUser) {
            $checkUser->bind_param("i", $borrower_id);
            $checkUser->execute();
            $checkUser->store_result();

            if ($checkUser->num_rows === 0) {
                $error = 'Your account could not be found. Please log out and log in again.';
            } else {
                $stmt = $conn->prepare("INSERT INTO loan_requests (borrower_id, amount, description, repayment_type, duration_months) VALUES (?, ?, ?, ?, ?)");
                if ($stmt) {
                    $amount_decimal = round((float) $amount, 2);
                    $desc = $description;
                    $dur = $repayment_type === 'installment' ? $duration_months : 0;

                    $stmt->bind_param("idssi", $borrower_id, $amount_decimal, $desc, $repayment_type, $dur);

                    try {
                        if ($stmt->execute()) {
                            $message = 'Loan request created successfully.';
                            $_POST = [];
                        } else {
                            $error = 'Failed to create the loan request. Please try again.';
                        }
                    } catch (mysqli_sql_exception $e) {
                        $error = 'Unable to create the loan request due to a data constraint. Please verify your account and input.';
                    }

                    $stmt->close();
                } else {
                    $error = 'Unable to prepare the request.';
                }
            }
            $checkUser->close();
        } else {
            $error = 'Unable to validate your account.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Loan Request</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: whitesmoke;
            color: #333;
        }

        .content-wrapper {
            margin-left: 250px;
            padding: 30px;
            min-height: calc(100vh - 7vh);
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 90px;
        }

        .form-container {
            width: 70%;
            max-width: 800px;
        }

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

        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 50px 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            min-height: 500px;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .col {
            flex: 1;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }

        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
            background: #fff;
        }

        input[type="number"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #333;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        select {
            cursor: pointer;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #333;
            color: white;
        }

        .btn-primary:hover {
            background-color: #000;
        }

        .btn-secondary {
            background-color: #666;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #555;
        }

        .message {
            color: green;
            margin-bottom: 20px;
            padding: 10px;
            background: #f0f8f0;
            border: 1px solid #d0e7d0;
            border-radius: 4px;
        }

        .error {
            color: red;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f0f0;
            border: 1px solid #e7d0d0;
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            .content-wrapper {
                margin-left: 0;
                padding: 20px;
                padding-top: 90px;
            }

            .page-title-fixed {
                left: 0;
            }

            .row {
                flex-direction: column;
                gap: 12px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
        <div class="form-container">
            <div class="page-title-fixed">
                <i class="fa-solid fa-file-circle-plus" style="color:#3498db; margin-right:8px;"></i>
                Create Loan Request
            </div>

            <div class="card">
                <?php if (!empty($message)) {
                    echo '<div class="message">' . htmlspecialchars($message) . '</div>';
                } ?>
                <?php if (!empty($error)) {
                    echo '<div class="error">' . htmlspecialchars($error) . '</div>';
                } ?>

                <form method="POST">
                    <div class="row">
                        <div class="col">
                            <label for="amount">Amount (BDT)</label>
                            <input type="number" id="amount" name="amount" placeholder="25000"
                                value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : ''; ?>"
                                required>
                        </div>
                        <div class="col">
                            <label for="repayment_type">Repayment Type</label>
                            <select id="repayment_type" name="repayment_type" onchange="toggleDuration()">
                                <option value="installment" <?php echo (!isset($_POST['repayment_type']) || $_POST['repayment_type'] === 'installment') ? 'selected' : ''; ?>>Installments
                                </option>
                                <option value="lump_sum" <?php echo (isset($_POST['repayment_type']) && $_POST['repayment_type'] === 'lump_sum') ? 'selected' : ''; ?>>Lump Sum</option>
                            </select>
                        </div>
                    </div>

                    <div id="duration_group" style="margin-bottom: 20px;">
                        <label for="duration_months">Duration (months)</label>
                        <input type="number" id="duration_months" name="duration_months" placeholder="24"
                            value="<?php echo isset($_POST['duration_months']) ? htmlspecialchars($_POST['duration_months']) : ''; ?>">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"
                            placeholder="Describe the purpose of this loan..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                        <button type="reset" class="btn btn-secondary">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleDuration() {
            var select = document.getElementById('repayment_type');
            var group = document.getElementById('duration_group');
            if (select.value === 'lump_sum') {
                group.style.display = 'none';
            } else {
                group.style.display = 'block';
            }
        }
        toggleDuration();
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>