<?php
require_once "config/db.php";

$message = "";

// Ensure PDO throws exceptions
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    $role = $_POST['role'];

    // Validation
    if (empty($username) || empty($password) || empty($confirm) || empty($role)) {
        $message = "❌ All fields are required.";
    } elseif (strlen($username) < 3) {
        $message = "❌ Username must be at least 3 characters.";
    } elseif ($password !== $confirm) {
        $message = "❌ Passwords do not match.";
    } elseif ($role === "admin") {
        $checkAdmin = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
        if ($checkAdmin->fetchColumn() > 0) {
            $message = "❌ An admin account already exists. Please login or register as staff.";
        }
    }

    // Proceed with registration if no error
    if (empty($message)) {
        // Check if username exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetchColumn() > 0) {
            $message = "❌ Username already taken. Please choose another.";
        } else {
            try {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $insert->execute([$username, $hashedPassword, $role]);

                $message = "✅ Registration successful! <a href='login.php'>Login here</a>";
            } catch (PDOException $e) {
                $message = "❌ Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Kenya Power System</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
            color: #fff;
        }

        .container {
            background: rgba(0, 0, 0, 0.65);
            padding: 2.5rem;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.75);
            width: 100%;
            max-width: 430px;
            text-align: center;
        }

        .logo {
            margin-bottom: 1.2rem;
        }

        .logo img {
            height: 80px;
            width: auto;
        }

        h2 {
            margin-bottom: 1rem;
            font-size: 1.8rem;
            color: #00e676;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            text-align: left;
        }

        input, select {
            padding: 0.9rem 1rem;
            font-size: 1rem;
            border: none;
            border-radius: 8px;
            background-color: #fdfdfd;
            color: #000;
            transition: box-shadow 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 2px #00e676;
        }

        select {
            background-color: #f9f9f9;
        }

        button {
            padding: 0.9rem;
            background-color: #00c853;
            color: #fff;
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

        .message {
            margin-top: 1rem;
            font-weight: bold;
            font-size: 15px;
        }

        .message a {
            color: #ffd600;
            text-decoration: underline;
        }

        .message.success {
            color: #00e676;
        }

        .message.error {
            color: #ff5252;
        }

        p {
            margin-top: 1.4rem;
            font-size: 15px;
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

            h2 {
                font-size: 1.5rem;
            }

            input, select, button {
                font-size: 16px;
                padding: 0.85rem;
            }

            .message, p {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <img src="images/logo.png" alt="Kenya Power Logo">
    </div>
    <h2>Create an Account</h2>

    <form method="POST" autocomplete="off">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
        </select>
        <button type="submit">Register</button>
    </form>

    <?php if ($message): ?>
        <div class="message <?= str_starts_with($message, '✅') ? 'success' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <p>Already registered? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
