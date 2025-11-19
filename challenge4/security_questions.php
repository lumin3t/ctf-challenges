<?php
session_start();
$flag = file_get_contents('flag.txt');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='../static/style.css'></head><body>";
echo "<div class='container'><h1>Login Successful!</h1>";
echo "<div class='success-box'>";
echo "<p>Welcome, " . ($_SESSION['username'] ?? 'User') . "!</p>";
echo "<div class='flag'>Flag: $flag</div>";
echo "</div>";
echo "<a href='index.php'>← Logout</a></div></body></html>";
?>