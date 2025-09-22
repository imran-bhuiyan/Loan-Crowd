<?php
// File: profile-ratings.php (Updated - CSS removed)
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user information
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Get user's overall rating statistics
$stmt = $conn->prepare("
    SELECT 
        AVG(score) as avg_rating,
        COUNT(*) as total_reviews,
        SUM(CASE WHEN score = 5 THEN 1 ELSE 0 END) as five_star,
        SUM(CASE WHEN score = 4 THEN 1 ELSE 0 END) as four_star,
        SUM(CASE WHEN score = 3 THEN 1 ELSE 0 END) as three_star,
        SUM(CASE WHEN score = 2 THEN 1 ELSE 0 END) as two_star,
        SUM(CASE WHEN score = 1 THEN 1 ELSE 0 END) as one_star
    FROM ratings 
    WHERE ratee_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$rating_stats = $result->fetch_assoc();

$avg_rating = $rating_stats['avg_rating'] ? round($rating_stats['avg_rating'], 1) : 0;
$total_reviews = $rating_stats['total_reviews'];

// Get recent reviews with rater information
$stmt = $conn->prepare("
    SELECT r.*, u.name as rater_name
    FROM ratings r
    JOIN users u ON r.rater_id = u.user_id
    WHERE r.ratee_id = ?
    ORDER BY r.created_at DESC
    LIMIT 10
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$recent_reviews = [];
while ($row = $result->fetch_assoc()) {
    $recent_reviews[] = $row;
}

// Calculate percentages for rating bars
$rating_percentages = [];
for ($i = 1; $i <= 5; $i++) {
    $star_names = [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five'];
    $key = $star_names[$i] . '_star';
    $count = isset($rating_stats[$key]) ? $rating_stats[$key] : 0;
    $rating_percentages[$i] = $total_reviews > 0 ? round(($count / $total_reviews) * 100) : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ratings & Reviews - LoanCrowd</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-title">
                    <h1>Ratings & Reviews</h1>
                    <p>View your reputation and feedback from other users</p>
                </div>
            </div>

            <div class="profile-content">
                <div class="profile-sidebar">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                        <div class="user-since">
                            Member since <?php echo date('M Y', strtotime($user['created_at'])); ?>
                        </div>
                        <div class="user-rating">
                            <div class="rating-score"><?php echo $avg_rating; ?>/5</div>
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= $avg_rating ? '' : 'empty'; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <div class="reviews-count">(<?php echo $total_reviews; ?> reviews)</div>
                        </div>
                    </div>
                </div>

                <div>
                    <!-- Tabs -->
                    <div class="profile-tabs">
                        <a href="profile.php" class="tab-btn">Personal Info</a>
                        <a href="profile-ratings.php" class="tab-btn active">Ratings & Review</a>
                        <a href="profile-security.php" class="tab-btn">Security</a>
                    </div>

                    <div class="ratings-section">
                        <!-- Rating Overview -->
                        <div class="rating-overview">
                            <div class="rating-big"><?php echo $avg_rating; ?></div>
                            <div class="rating-label">Overall Rating</div>
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= $avg_rating ? '' : 'empty'; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <p><?php echo $total_reviews; ?> total reviews</p>
                        </div>

                        <!-- Rating Distribution -->
                        <?php if ($total_reviews > 0): ?>
                        <div class="rating-distribution">
                            <h3>Rating Distribution</h3>
                            <div class="rating-bars">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                <div class="rating-item">
                                    <div class="rating-stars">
                                        <?php for ($j = 1; $j <= 5; $j++): ?>
                                            <span class="star <?php echo $j <= $i ? 'filled' : 'empty'; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="rating-bar">
                                        <div class="rating-fill" style="width: <?php echo $rating_percentages[$i]; ?>%"></div>
                                    </div>
                                    <div class="rating-count"><?php echo $rating_percentages[$i]; ?>%</div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Recent Reviews -->
                        <div class="reviews-section">
                            <h3>Recent Reviews</h3>
                            <?php foreach ($recent_reviews as $index => $review): ?>
                                <div class="review-item" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                                    <div class="review-header">
                                        <div class="reviewer-avatar">
                                            <?php echo strtoupper(substr($review['rater_name'], 0, 1)); ?>
                                        </div>
                                        <div class="reviewer-info">
                                            <h4><?php echo htmlspecialchars($review['rater_name']); ?></h4>
                                            <div class="review-date">
                                                <?php echo date('M j, Y', strtotime($review['created_at'])); ?>
                                            </div>
                                        </div>
                                        <div class="review-rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="star <?php echo $i <= $review['score'] ? '' : 'empty'; ?>">★</span>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($review['review'])): ?>
                                        <div class="review-text">
                                            "<?php echo htmlspecialchars($review['review']); ?>"
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="no-reviews">
                            <div class="no-reviews-icon">⭐</div>
                            <h3>No Reviews Yet</h3>
                            <p>You haven't received any reviews yet. Complete some transactions to start building your reputation!</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animate rating bars on page load
        document.addEventListener('DOMContentLoaded', function() {
            const ratingFills = document.querySelectorAll('.rating-fill');
            
            setTimeout(() => {
                ratingFills.forEach(fill => {
                    const width = fill.style.width;
                    fill.style.width = '0%';
                    setTimeout(() => {
                        fill.style.width = width;
                    }, 100);
                });
            }, 300);

            // Animate review items
            const reviewItems = document.querySelectorAll('.review-item');
            reviewItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 500 + (index * 100));
            });
        });
    </script>
</body>
</html>