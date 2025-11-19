<?php
session_start();
$flag = file_get_contents('flag.txt');

// Store flag in JavaScript variable for XSS access
echo "<script>const SECRET_FLAG = '$flag';</script>";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Wall</title>
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Feedback Wall</h1>
            <p class="subtitle">What our community is saying</p>
        </div>

        <div class="feedback-wall">
            <h3>💬 Community Comments</h3>
            
            <?php if (empty($_SESSION['feedback'])): ?>
                <div class="no-feedback">
                    <p>No feedback yet. Be the first to comment!</p>
                </div>
            <?php else: ?>
                <div class="feedback-list">
                    <?php foreach (array_reverse($_SESSION['feedback']) as $index => $item): ?>
                        <div class="feedback-item">
                            <div class="feedback-meta">
                                <span class="timestamp"><?php echo htmlspecialchars($item['timestamp']); ?></span>
                                <span class="comment-id">#<?php echo count($_SESSION['feedback']) - $index; ?></span>
                            </div>
                            <div class="feedback-content">
                                <!-- VULNERABLE: Direct output without sanitization -->
                                <?php echo $item['comment']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="navigation">
            <a href="index.php" class="nav-btn">← Back to Feedback Form</a>
            <a href="../" class="nav-btn">← Back to Challenges</a>
        </div>
    </div>

    <script>
    // Client-side "protection" that does nothing
    console.log("Feedback wall loaded. SECRET_FLAG variable is available in console.");
    </script>
</body>
</html>