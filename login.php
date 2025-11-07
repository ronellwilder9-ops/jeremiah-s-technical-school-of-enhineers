<?php
session_start();
require_once "config/db.php";

// Ensure PDO throws exceptions
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Check if staff is verified
            if ($user['role'] !== 'admin' && !$user['verified']) {
                $message = "❌ Your account is not yet verified by admin.";
            } else {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ];

                // Redirect by role
                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: staff_dashboard.php");
                }
                exit;
            }
        } else {
            $message = "❌ Invalid username or password!";
        }
    } else {
        $message = "❌ Please fill in all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - Kenya Power System</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
        }

        .container {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
            padding: 2.5rem 2rem;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .logo {
            width: 80px;
            height: auto;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #00e676;
        }

        h2 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: #e0e0e0;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        input {
            padding: 0.9rem 1rem;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
            background: #f1f1f1;
            color: #2c3e50;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 0 2px #00e67655;
        }

        button {
            padding: 0.9rem;
            background-color: #00c853;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #00b248;
        }

        .error {
            margin-top: 1rem;
            color: #ff5252;
            font-weight: bold;
        }

        p {
            margin-top: 1.4rem;
            font-size: 0.95rem;
            color: #e0e0e0;
        }

        a {
            color: #ffd600;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .container {
                padding: 2rem 1.2rem;
            }

            h1 {
                font-size: 1.6rem;
            }

            h2 {
                font-size: 1rem;
            }

            input, button {
                font-size: 1rem;
                padding: 0.8rem;
            }

            p {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <img src="images/logo.png" alt="Kenya Power Logo" class="logo">
    <h1>Kenya Power System</h1>
    <h2>Secure Login Portal</h2>

    <form method="POST" autocomplete="off">
        <input type="text" name="username" placeholder="Enter username" required autofocus>
        <input type="password" name="password" placeholder="Enter password" required>
        <button type="submit">Login</button>
    </form>

    <?php if (!empty($message)): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
