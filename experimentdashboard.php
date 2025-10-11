<?php
session_start();

// Prevent browser from caching
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// If no session, go back to login
if (!isset($_SESSION['username'])) {
    header("Location: experimentlogin.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: experimentlogin.php");
    exit();
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9ecef; }
        .dashboard {
            width: 400px; margin: 100px auto; padding: 20px;
            background: white; border-radius: 10px;
            text-align: center; box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        a { display: inline-block; margin-top: 20px; text-decoration: none; color: red; }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
        <p>You are logged in as <b><?= htmlspecialchars($role) ?></b>.</p>

        <?php if ($role === "admin"): ?>
            <p>✅ You have full access to the system.</p>
        <?php else: ?>
            <p>👤 You have limited access as a user.</p>
        <?php endif; ?>

        <a href="?logout=true">Logout</a>
    </div>
</body>
</html>
