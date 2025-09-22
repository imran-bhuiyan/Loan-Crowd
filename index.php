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
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        /* Hero Section */
        #top {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #7f8c8d 100%);
            color: white;
            text-align: center;
            padding: 80px 20px 100px;
            position: relative;
        }

        #top h1 {
            font-size: 3.2em;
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
        .top_left_btn, .top_right_btn {
            padding: 15px 30px;
            font-size: 16px;
            font-weight: 600;
            border: 2px solid transparent;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 10px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .top_left_btn {
            background-color: #e74c3c;
            color: white;
            border-color: #e74c3c;
        }

        .top_left_btn:hover {
            background-color: #c0392b;
            border-color: #c0392b;
            transform: translateY(-2px);
        }

        .top_right_btn {
            background-color: transparent;
            color: white;
            border-color: white;
        }

        .top_right_btn:hover {
            background-color: white;
            color: #2c3e50;
            transform: translateY(-2px);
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
            padding: 40px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 300px;
            text-align: center;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .mid-1:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .mid-1::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mid-1:nth-child(1)::before {
            background-color: #f39c12;
            content: '🔧';
            font-size: 20px;
            line-height: 50px;
            text-align: center;
        }

        .mid-1:nth-child(2)::before {
            background-color: #e67e22;
            content: '💰';
            font-size: 20px;
            line-height: 50px;
            text-align: center;
        }

        .mid-1:nth-child(3)::before {
            background-color: #f1c40f;
            content: '⭐';
            font-size: 20px;
            line-height: 50px;
            text-align: center;
        }

        .mid-1 h4 {
            font-size: 1.4em;
            font-weight: 600;
            margin: 30px 0 20px;
            color: #2c3e50;
        }

        .mid-1 p {
            font-size: 15px;
            line-height: 1.6;
            color: #666;
            text-align: left;
        }

        /* Footer */
        #footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 60px 20px 40px;
            margin-top: 50px;
        }

        .footer-content {
            display: flex;
            justify-content: space-around;
            max-width: 1000px;
            margin: 0 auto 40px;
            flex-wrap: wrap;
        }

        .footer-section {
            margin: 20px 0;
        }

        .footer-section h4 {
            font-size: 1.1em;
            margin-bottom: 15px;
            color: #ecf0f1;
            font-weight: 600;
        }

        .footer-section a {
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            margin: 8px 0;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: #3498db;
        }

        #footer p {
            border-top: 1px solid #34495e;
            padding-top: 20px;
            margin-top: 20px;
            font-size: 14px;
            color: #95a5a6;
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

            .top_left_btn, .top_right_btn {
                display: block;
                margin: 10px auto;
                width: 200px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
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
        <button class="top_left_btn">Apply For Loan</button>
        <button class="top_right_btn">Browse Campaigns</button>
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
    
    <div id="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Company</h4>
                <a href="#">About Us</a>
                <a href="#">Careers</a>
                <a href="#">Press</a>
                <a href="#">Blog</a>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <a href="#">Help Center</a>
                <a href="#">Contact Us</a>
                <a href="#">FAQ</a>
                <a href="#">Community</a>
            </div>
            <div class="footer-section">
                <h4>Legal</h4>
                <a href="#">Terms of Service</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Security</a>
            </div>
            <div class="footer-section">
                <h4>Connect</h4>
                <a href="#">LinkedIn</a>
                <a href="#">Twitter</a>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
            </div>
        </div>
        <p>© 2024 LoanCrowd. All rights reserved. Professional lending and crowdfunding platform.</p>
    </div>
</body>

</html>