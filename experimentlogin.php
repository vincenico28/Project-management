<?php
session_start(); // ✅ start first!

// Prevent browser from caching
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// If already logged in, never show login page
if (isset($_SESSION['username'])) {
    header("Location: experimentdashboard.php");
    exit();
}

// Dummy accounts (replace with DB later)
$accounts = [
    "admin" => ["password" => "admin123", "role" => "admin"],
    "user"  => ["password" => "user123", "role" => "user"]
];

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (isset($accounts[$username]) && $accounts[$username]['password'] === $password) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $accounts[$username]['role'];
        header("Location: experimentdashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        .login-box {
            width: 300px; margin: 100px auto; padding: 20px;
            background: white; border-radius: 10px; text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input { width: 90%; padding: 10px; margin: 10px 0; }
        button { padding: 10px 20px; background: #007bff; border: none; color: white; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required 
                   autocomplete="off" onfocus="this.removeAttribute('readonly');" readonly><br>
            <input type="password" name="password" placeholder="Password" required 
                   autocomplete="new-password" onfocus="this.removeAttribute('readonly');" readonly><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
