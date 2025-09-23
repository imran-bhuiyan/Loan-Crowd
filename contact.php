<?php
session_start();
include 'db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message_text);
        
        if ($stmt->execute()) {
            $message = "Thank you for your message! We'll get back to you soon.";
            // Clear form data
            $name = $email = $subject = $message_text = '';
        } else {
            $error = "Sorry, there was an error sending your message. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - LoanCrowd</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="contact-page">
            <div class="contact-header">
                <h1>Contact Us</h1>
                <p>Have a question or need help? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
            
            <div class="contact-content">
                <div class="contact-form-container">
                    <?php if ($message): ?>
                        <div class="success-message">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="error-message">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form class="contact-form" method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($message_text ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
                
                <div class="contact-info">
                    <div class="info-card">
                        <h3>Get in Touch</h3>
                        <div class="info-item">
                            <strong>Email:</strong>
                            <span>support@loancrowd.com</span>
                        </div>
                        <div class="info-item">
                            <strong>Phone:</strong>
                            <span>+1 (555) 123-4567</span>
                        </div>
                        <div class="info-item">
                            <strong>Address:</strong>
                            <span>123 Financial Street<br>New York, NY 10001</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3>Business Hours</h3>
                        <div class="info-item">
                            <strong>Monday - Friday:</strong>
                            <span>9:00 AM - 6:00 PM</span>
                        </div>
                        <div class="info-item">
                            <strong>Saturday:</strong>
                            <span>10:00 AM - 4:00 PM</span>
                        </div>
                        <div class="info-item">
                            <strong>Sunday:</strong>
                            <span>Closed</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3>Quick Links</h3>
                        <ul class="quick-links">
                            <li><a href="dashboard.php">My Dashboard</a></li>
                            <li><a href="campaigns.php">Browse Campaigns</a></li>
                            <li><a href="profile.php">My Profile</a></li>
                            <li><a href="index.php">Home</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
