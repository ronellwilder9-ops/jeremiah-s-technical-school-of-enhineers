<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Handle vehicle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO vehicle_entries 
        (plate, driver_name, id_number, phone, vehicle_type, purpose, department) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['plate'], $_POST['driver_name'], $_POST['id_number'], $_POST['phone'],
        $_POST['vehicle_type'], $_POST['purpose'], $_POST['department']
    ]);
    header("Location: staff_dashboard.php");
    exit;
}

$entries = $pdo->query("SELECT * FROM vehicle_entries ORDER BY entry_time DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kenya Power | Staff Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    :root {
      --primary-color: #004b87;
      --secondary-color: #f1c40f;
      --background: #f8f9fa;
      --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--background);
    }

    .navbar {
      background-color: var(--primary-color);
      padding: 0.75rem 1.5rem;
    }

    .navbar-brand img {
      height: 42px;
      margin-right: 8px;
    }

    .navbar .nav-link {
      color: #fff;
      font-weight: 500;
      margin-left: 15px;
      transition: color 0.3s;
    }

    .navbar .nav-link:hover {
      color: var(--secondary-color);
    }

    .entry-form {
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: var(--card-shadow);
      transition: transform 0.2s;
    }

    .entry-form:hover {
      transform: translateY(-2px);
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(0, 75, 135, 0.2);
    }

    .btn-success {
      background-color: #28a745;
      border: none;
    }

    .btn-success:hover {
      background-color: #218838;
    }

    h4, h5 {
      font-weight: 600;
      color: var(--primary-color);
    }

    .table-responsive {
      background: #fff;
      padding: 1rem;
      border-radius: 10px;
      box-shadow: var(--card-shadow);
    }

    .table th {
      background-color: var(--primary-color);
      color: #fff;
    }

    .table td, .table th {
      vertical-align: middle;
    }

    .gallery img {
      height: 140px;
      width: 100%;
      object-fit: cover;
      border-radius: 8px;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .gallery img:hover {
      transform: scale(1.03);
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    footer {
      background-color: var(--primary-color);
      color: #fff;
      padding: 1rem;
      text-align: center;
      font-size: 0.95rem;
      margin-top: 50px;
      box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05);
    }

    hr {
      border-top: 2px solid var(--primary-color);
      opacity: 0.2;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/logo.png" alt="Kenya Power Logo"> <span>Kenya Power</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a href="staff_dashboard.php" class="nav-link active">Dashboard</a></li>
        <li class="nav-item"><a href="register.php" class="nav-link">Register</a></li>
        <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
        <li class="nav-item"><a href="logout.php" class="nav-link text-warning">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Container -->
<div class="container py-4">
  <div class="row g-4">
    <!-- Entry Form -->
    <div class="col-md-6">
      <div class="entry-form">
        <h4 class="mb-3">Vehicle Entry Form</h4>
        <form method="POST">
          <div class="mb-3"><input type="text" name="plate" class="form-control" placeholder="Number Plate" required></div>
          <div class="mb-3"><input type="text" name="driver_name" class="form-control" placeholder="Driver Name" required></div>
          <div class="mb-3"><input type="text" name="id_number" class="form-control" placeholder="ID/Passport Number" required></div>
          <div class="mb-3"><input type="text" name="phone" class="form-control" placeholder="Phone Number"></div>
          <div class="mb-3"><input type="text" name="vehicle_type" class="form-control" placeholder="Vehicle Type"></div>
          <div class="mb-3"><textarea name="purpose" class="form-control" rows="2" placeholder="Purpose of Visit"></textarea></div>
          <div class="mb-3"><input type="text" name="department" class="form-control" placeholder="Department to Visit"></div>
          <button type="submit" class="btn btn-success w-100">Submit Entry</button>
        </form>
      </div>
    </div>

    <!-- Entries Table -->
    <div class="col-md-6">
      <h4 class="mb-3">Recent Vehicle Entries</h4>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Plate</th>
              <th>Driver</th>
              <th>ID</th>
              <th>Time</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($entries as $index => $entry): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($entry['plate']) ?></td>
                <td><?= htmlspecialchars($entry['driver_name']) ?></td>
                <td><?= htmlspecialchars($entry['id_number']) ?></td>
                <td><?= date('d-M-Y H:i', strtotime($entry['entry_time'])) ?></td>
              </tr>
            <?php endforeach ?>
            <?php if (!$entries): ?>
              <tr><td colspan="5" class="text-center text-muted">No entries recorded yet.</td></tr>
            <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Gallery -->
  <hr class="my-5">
  <h5 class="mb-4 text-center">Departments & Facilities</h5>
  <div class="row gallery text-center">
    <div class="col-6 col-md-3 mb-3"><img src="images/ENGINEERING.png" alt="Engineering"></div>
    <div class="col-6 col-md-3 mb-3"><img src="images/image1.png" alt="Facility 1"></div>
    <div class="col-6 col-md-3 mb-3"><img src="images/image2.png" alt="Facility 2"></div>
    <div class="col-6 col-md-3 mb-3"><img src="images/image3.png" alt="Facility 3"></div>
  </div>
</div>

<!-- Footer -->
<footer>
  &copy; <?= date("Y") ?> Kenya Power | Staff Portal. All rights reserved.
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
