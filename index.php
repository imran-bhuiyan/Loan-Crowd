<?php
include 'db.php';
?>
<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoanCrowd</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        /* Hero Section */
        #top {
            background: linear-gradient(rgba(44, 62, 80, 0.6), rgba(44, 62, 80, 0.6)), url('hero-image.jpg') center/cover no-repeat;
            color: white;
            text-align: center;
            padding: 120px 20px 100px;
            position: relative;
        }

        #top h1 {
            font-size: 3em;
            font-weight: 300;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        #top p {
            font-size: 1.2em;
            line-height: 1.6;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.95;
        }

        /* Buttons */
        .top_left_btn,
        .top_right_btn {
            padding: 15px 30px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 10px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-block;
            border: none;
        }

        .top_left_btn {
            background-color: #e74c3c;
            color: white;
        }

        .top_left_btn:hover {
            background-color: #c0392b;
        }

        .top_right_btn {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .top_right_btn:hover {
            background-color: white;
            color: #2c3e50;
        }

        /* Middle Section */
        #mid {
            display: flex;
            justify-content: space-around;
            align-items: stretch;
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
            gap: 30px;
            flex-wrap: wrap;
        }

        .mid-1 {
            background-color: white;
            padding: 30px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            flex: 1;
            min-width: 300px;
            text-align: left;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .mid-1:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .mid-1 h4 {
            font-size: 1.4em;
            font-weight: 600;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .mid-1 p {
            font-size: 15px;
            line-height: 1.6;
            color: #666;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            #top h1 {
                font-size: 2.2em;
            }

            #top p {
                font-size: 1.1em;
            }

            #mid {
                flex-direction: column;
                padding: 40px 15px;
            }

            .top_left_btn,
            .top_right_btn {
                display: block;
                margin: 10px auto;
                width: 200px;
            }
        }
    </style>
</head>

<body>
    <div id="top">
        <h1>Professional Lending & Crowdfunding Platform</h1>
        <p>Connect borrowers with investors through our secure, transparent,
            and efficient lending marketplace. Get the funding you need or
            invest in promising opportunities.</p>
        <a href="#" class="top_left_btn">Apply For Loan</a>
        <a href="#" class="top_right_btn">Browse Campaigns</a>
    </div>

    <div id="mid">
        <div class="mid-1">
            <h4>How Loan System Works</h4>
            <p>Our streamlined loan application process
                connects qualified borrowers with verified
                lenders. Complete your profile, submit
                documentation, and receive competitive
                offers within 24 hours.</p>
        </div>
        <div class="mid-1">
            <h4>How Crowdfunding Works</h4>
            <p>Create compelling campaigns to raise
                funds from multiple investors. Our
                platform provides tools for campaign
                management, investor communication,
                and secure fund distribution.</p>
        </div>
        <div class="mid-1">
            <h4>Transparency & Ratings</h4>
            <p>Every user and transaction is verified and
                rated. Our transparent system ensures
                trust through detailed reporting, user
                reviews, and comprehensive security
                measures.</p>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>