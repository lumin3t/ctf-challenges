<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];
    
    // No sanitization - vulnerable to XSS!
    $_SESSION['feedback'][] = [
        'comment' => $comment,
        'timestamp' => date('Y-m-d H:i:s')
    ];
}

header('Location: index.php');
exit();