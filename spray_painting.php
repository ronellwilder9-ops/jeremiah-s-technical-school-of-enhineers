<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spray Painting</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f7fb; font-family: 'Segoe UI', sans-serif; }
    .container { margin-top: 60px; }
    .card { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 20px; }
    .card h2 { color: #004b87; }
    .btn-back { margin-top: 20px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <h2>Spray Painting</h2>
      <p>This is the <strong>Spray Painting</strong> page for administrative control.</p>
      <a href="admin_dashboard.php" class="btn btn-primary btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
