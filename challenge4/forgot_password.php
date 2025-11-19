<?php
session_start();
$flag = file_get_contents('flag.txt');

// Handle password reset
if (isset($_POST['reset_password'])) {
    $username = $_POST['username'] ?? '';
    
    if ($username === 'admin') {
        $all_correct = true;
        
        // Questions that will be validated CLIENT-SIDE in JavaScript
        $questions = [
            'What is your favorite color?' => $_POST['color'] ?? '',
            'What is your pet\'s name?' => $_POST['pet'] ?? '',
            'What city were you born in?' => $_POST['city'] ?? ''
        ];
        
        // Server doesn't actually check - relies on client-side validation!
        echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='../static/style.css'></head><body>";
        echo "<div class='container'><h1>Password Reset Successful!</h1>";
        echo "<div class='success-box'>";
        echo "<p>Your new password has been sent to your email.</p>";
        echo "<div class='flag'>Flag: $flag</div>";
        echo "</div>";
        echo "<a href='index.php'>← Back to Login</a></div></body></html>";
        exit();
    } else {
        $error = "Username not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <div class="container">
        <h1>Forgot Password</h1>
        <p>Answer your security questions to reset your password</p>
        
        <div class="info-box">
            <h3>Account Recovery</h3>
            <p>Answer all security questions correctly to reset your password.</p>
            <p><em>Our advanced client-side validation ensures only you can access your account!</em></p>
        </div>

        <form method="POST" onsubmit="return validateSecurityQuestions()">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" value="admin" readonly style="background: #f0f0f0;">
            </div>
            
            <div class="form-group">
                <label>What is your favorite color?</label>
                <input type="text" name="color" id="color" placeholder="Your answer" required>
            </div>
            
            <div class="form-group">
                <label>What is your pet's name?</label>
                <input type="text" name="pet" id="pet" placeholder="Your answer" required>
            </div>
            
            <div class="form-group">
                <label>What city were you born in?</label>
                <input type="text" name="city" id="city" placeholder="Your answer" required>
            </div>
            
            <button type="submit" name="reset_password">Reset Password</button>
        </form>

        <?php if (isset($error)): ?>
            <div class="error"> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="navigation">
            <a href="index.php">← Back to Login</a>
            <a href="../">← Back to challenges</a>
        </div>
    </div>

    <script>
    // Client-side "security" validation
    const SECURITY_ANSWERS = {
        color: 'blue',
        pet: 'max', 
        city: 'london'
    };
    
    function validateSecurityQuestions() {
        const color = document.getElementById('color').value.toLowerCase().trim();
        const pet = document.getElementById('pet').value.toLowerCase().trim();
        const city = document.getElementById('city').value.toLowerCase().trim();
        
        if (color === SECURITY_ANSWERS.color && 
            pet === SECURITY_ANSWERS.pet && 
            city === SECURITY_ANSWERS.city) {
            alert('Security questions verified! Resetting password...');
            return true;
        } else {
            alert('SSecurity questions incorrect! Please try again.');
            return false;
        }
    }
    
    // Debug function left by developer
    function showDebugInfo() {
        console.log('Security System Debug Info:');
        console.log('Expected answers:', SECURITY_ANSWERS);
    }
    
    // Auto-run debug on page load
    window.addEventListener('load', showDebugInfo);
    </script>
</body>
</html>