<?php
// Start session for storing feedback
session_start();
if (!isset($_SESSION['feedback'])) {
    $_SESSION['feedback'] = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Community Feedback Wall</title>
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Community Feedback Wall</h1>
            <p class="subtitle">Share your thoughts with the community!</p>
        </div>

        <div class="info-box">
            <h3>About This System</h3>
            <p>This feedback system allows team members to share suggestions and comments. All feedback is displayed publicly on the wall.</p>
            <p><strong>Note:</strong> This is a brand new system - we're still working on improvements!</p>
        </div>

        <div class="feedback-form">
            <h3>Leave Feedback</h3>
            <form action="submit.php" method="POST">
                <div class="form-group">
                    <label for="comment">Your Comment:</label>
                    <br>
                    <textarea name="comment" id="comment" rows="4" placeholder="Enter your feedback here..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">Submit Feedback</button>
            </form>
        </div>

        <div class="navigation">
            <a href="wall.php" class="nav-btn">View Feedback Wall</a>
            <a href="../" class="nav-btn">← Back to Challenges</a>
        </div>
    </div>
</body>
</html>