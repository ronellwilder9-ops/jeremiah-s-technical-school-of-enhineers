<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $plate = trim($_POST['plate']);
    $driver = trim($_POST['driver']);
    $time = date("Y-m-d H:i:s");

    $entry = [
        "plate" => $plate,
        "driver" => $driver,
        "time"  => $time
    ];

    $_SESSION['vehicles'][] = $entry;
}

header("Location: index.php");
exit;
