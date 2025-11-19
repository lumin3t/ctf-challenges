<?php
session_start();
$flag = file_get_contents('flag.txt');

// Fake user database
$users = [
    'admin' => [
        'password' => 'super_secure_password_123!',
        'security_questions' => [
            'What is your favorite color?' => 'blue',
            'What is your pet\'s name?' => 'max',
            'What city were you born in?' => 'london'
        ]
    ]
];

// Handle login
if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: security_questions.php');
        exit();
    } else {
        $login_error = "Invalid username or password!";
    }
}

// If already logged in, redirect to security questions
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: security_questions.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Login</h1>
        <p>Access the admin dashboard</p>
        
        <div class="warning-box">
            <h3>Security Notice</h3>
            <p>Brute force protection enabled. After 3 failed attempts, account will be locked for 1 hour.</p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" value="admin" readonly >
            </div>
            <div class="form-group">
                <label>Password:</label> <br>
                <input type="password" name="password" placeholder="Enter password" required> <br><br>
            </div>
            <button type="submit" name="login">Login</button>
        </form>

        <?php if (isset($login_error)): ?>
            <div class="error"><?php echo $login_error; ?></div>
            <div class="hint">
                <p><strong>Hint:</strong> Can't guess the password? Try the <a href="forgot_password.php">Forgot Password</a> page!</p>
            </div>
        <?php endif; ?>

        <div class="login-links">
            <a href="../">← Back to challenges</a>
        </div>
    </div>
</body>
</html>