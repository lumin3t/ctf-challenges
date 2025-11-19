<?php
if (isset($_POST['username'])) {
    setcookie("role", "user", time() + 3600, "/");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Challenge 1 - Role Check</title>
    <link rel="stylesheet" href="../static/style.css">
</head>
<body>
    <div class="container">
        <h1>User Login</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter any username" required>
            <button type="submit">Login</button>
        </form>
        <p><a href="admin.php">Admin Panel</a></p>
        <p><a href="../">← Back to challenges</a></p>
    </div>
</body>
</html>