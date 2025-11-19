<?php
if (isset($_COOKIE['role']) && $_COOKIE['role'] === "admin") {
    $flag = file_get_contents("flag.txt");
    echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='../static/style.css'></head><body>";
    echo "<div class='container'><h1>Admin Panel</h1><div class='flag'>Flag: " . htmlspecialchars($flag) . "</div>";
    echo "<a href='../'>← Back to challenges</a></div></body></html>";
} else {
    echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='../static/style.css'></head><body>";
    echo "<div class='container'><h1>Access Denied</h1><p>Insufficient privileges.</p>";
    echo "<a href='../'>← Back to challenges</a></div></body></html>";
}
?>