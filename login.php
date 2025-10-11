<?php
session_start();
include("connection.php");

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] === 'admin' || $_SESSION['username'] === 'admin') {
        header("Location: admin/adminpage.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get POST values safely
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password (use password_hash in DB ideally)
            if ($user['password'] === $password) { // ⚠️ Replace with password_verify() if hashed
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] === 'admin' || $user['username'] === 'admin') {
                    header("Location: admin/adminpage.php");
                } else {
                    header("Location: user_dashboard.php");
                }
                exit();
            } else {
                $_SESSION['message'] = "❌ Invalid username or password!";
            }
        } else {
            $_SESSION['message'] = "❌ Invalid username or password!";
        }

        $stmt->close();
    } else {
        $_SESSION['message'] = "⚠️ Please enter both username and password.";
    }

    $conn->close();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link rel="stylesheet" href="loginstyle.css">
</head>
<body>
    <div class="container">
        <main class="login-box" role="main">
            <div class="header">
                <div class="logo">
                    <!-- Heart with ECG Line using SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 90">
                        <path d="M50 80 L20 50 A20 20 0 0 1 50 20 A20 20 0 0 1 80 50 Z" fill="red"/>
                        <polyline points="15,45 35,45 40,35 45,55 50,25 55,65 60,45 85,45"
                                  stroke="white" stroke-width="3" fill="none"/>
                    </svg>
                </div>
                <h2>Health Care</h2>
            </div>

            <form action="" method="post">
                <div>
                    <label for="email">Username or Email</label>
                    <input id="email" name="username" type="text" placeholder="Enter Username or Email" required />
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter Password"
                           title="Must contain at least 8 characters, including uppercase, lowercase, and a number"
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required />
                </div>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="error" style="color:red; font-size:14px; margin-top:10px;">
                        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="actions">
                    <label><input type="checkbox" onclick="togglePassword()"> Show Password</label>
                    <button class="btn" type="submit">Sign in</button>
                </div>

                <div class="foot">Forgot your password? Please contact the IT Department.</div>
            </form>
        </main>
    </div>

    <script>
        function togglePassword() {
            var pwField = document.getElementById("password");
            pwField.type = pwField.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
