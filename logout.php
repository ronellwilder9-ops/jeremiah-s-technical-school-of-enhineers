<?php
session_start();
require_once "config/db.php";

// If user is logged in, update last_active before logging out
if (isset($_SESSION['user'])) {
    $stmt = $conn->prepare("UPDATE users SET last_active = NULL WHERE id = ?");
    $stmt->execute([$_SESSION['user']['id']]);
}

// Destroy session and redirect
session_unset();
session_destroy();
header("Location: login.php");
exit;
