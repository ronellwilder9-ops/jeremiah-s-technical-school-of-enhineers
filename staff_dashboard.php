<?php
session_start();
require 'config/db.php';

// Restrict to staff users
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'staff') {
    header("Location: login.php");
    exit;
}

// Update last_active
$stmt = $conn->prepare("UPDATE users SET last_active = NOW() WHERE id = ?");
$stmt->execute([$_SESSION['user']['id']]);

// Handle entry form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entry_submit'])) {
    $plate         = trim($_POST['plate'] ?? '');
    $driver_name   = trim($_POST['driver_name'] ?? '');
    $id_number     = trim($_POST['id_number'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $vehicle_type  = trim($_POST['vehicle_type'] ?? '');
    $purpose       = trim($_POST['purpose'] ?? '');
    $department    = trim($_POST['department'] ?? '');

    if ($plate && $driver_name && $id_number) {
        $stmt = $conn->prepare("
            INSERT INTO vehicle_entries 
            (plate, driver_name, id_number, phone, vehicle_type, purpose, department) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$plate, $driver_name, $id_number, $phone, $vehicle_type, $purpose, $department]);
        header("Location: staff_dashboard.php?success=1");
        exit;
    }
}

// Handle sign out
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sign_out_id'])) {
    $signOutId = intval($_POST['sign_out_id']);
    $conn->prepare("UPDATE vehicle_entries SET sign_out_time = NOW() WHERE id = ? AND sign_out_time IS NULL")
         ->execute([$signOutId]);
    header("Location: staff_dashboard.php?signout=1");
    exit;
}

// Fetch entries
$entries = $conn->query("SELECT * FROM vehicle_entries ORDER BY entry_time DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Staff Dashboard - Kenya Power</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background: #f4f7fa; font-family: 'Segoe UI', sans-serif; }
    .header {
      position: fixed; top: 0; left: 0; right: 0;
      background-color: #004b87; color: white;
      padding: 1rem 2rem; display: flex;
      justify-content: space-between; align-items: center;
      z-index: 1000; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    .header img { height: 45px; }
    .container { margin-top: 110px; margin-bottom: 2rem; }
    .entry-form, .table-wrapper {
      background: white; padding: 1.5rem;
      border-radius: 12px; box-shadow: 0 0 12px rgba(0,0,0,0.05);
      margin-bottom: 1.5rem;
    }
    .logout-btn {
      background-color: #ff4d4d; color: white;
      padding: 0.5rem 1rem; border-radius: 6px;
      text-decoration: none; font-size: 0.9rem;
    }
    .logout-btn:hover { background-color: #d70000; }
    .table th, .table td {
      vertical-align: middle; font-size: 0.9rem;
    }
    .alert-success {
      background-color: #d1e7dd;
      border-color: #badbcc;
      color: #0f5132;
      font-size: 0.95rem;
    }
    .image-gallery img {
      max-height: 130px; object-fit: cover;
      width: 100%; border-radius: 8px;
      border: 2px solid #e0e0e0;
    }
    .btn-signout {
      background-color: #f9a825;
      color: white; font-size: 0.85rem;
    }
    .btn-signout:hover { background-color: #f57f17; }
    @media (max-width: 768px) {
      .header h5 { font-size: 1rem; }
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="d-flex align-items-center gap-3">
    <img src="images/logo.png" alt="Kenya Power Logo" />
    <h5 class="m-0">Kenya Power Staff Dashboard</h5>
  </div>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- Main -->
<div class="container">
  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success text-center">✅ Vehicle entry recorded successfully.</div>
  <?php elseif (isset($_GET['signout'])): ?>
    <div class="alert alert-success text-center">🚗 Vehicle signed out successfully.</div>
  <?php endif; ?>

  <div class="row">
    <!-- Entry Form -->
    <div class="col-md-6">
      <div class="entry-form">
        <h5 class="mb-3">Vehicle Entry Form</h5>
        <form method="POST" novalidate>
          <input type="hidden" name="entry_submit" value="1">
          <div class="mb-3"><label class="form-label">Number Plate <span class="text-danger">*</span></label><input type="text" name="plate" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Driver Name <span class="text-danger">*</span></label><input type="text" name="driver_name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">ID/Passport Number <span class="text-danger">*</span></label><input type="text" name="id_number" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Phone Number</label><input type="text" name="phone" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Vehicle Type</label><input type="text" name="vehicle_type" class="form-control"></div>
          <div class="mb-3"><label class="form-label">Purpose of Visit</label><textarea name="purpose" class="form-control" rows="2"></textarea></div>
          <div class="mb-3">
            <label class="form-label">Department Being Visited</label>
            <select name="department" class="form-select" required>
              <option value="">-- Select Department --</option>
              <option value="Light vehicle section">Light vehicle section</option>
              <option value="Heavy vehicles section">Heavy vehicles section</option>
              <option value="Plant section">Plant section</option>
              <optgroup label="Body Shop Sections">
                <option value="Panel Beating Section">Panel Beating Section</option>
                <option value="Welding Section">Welding Section</option>
                <option value="Spray Painting Section">Spray Painting Section</option>
              </optgroup>
            </select>
          </div>
          <button type="submit" class="btn btn-primary w-100">Submit Entry</button>
        </form>
      </div>
    </div>

    <!-- Entries Table -->
    <div class="col-md-6">
      <div class="table-wrapper">
        <h5 class="mb-3">Recent Vehicle Entries</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped text-center align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Plate</th>
                <th>Driver</th>
                <th>In</th>
                <th>Out</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($entries): ?>
                <?php foreach ($entries as $index => $entry): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($entry['plate']) ?></td>
                    <td><?= htmlspecialchars($entry['driver_name']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($entry['entry_time'])) ?></td>
                    <td>
                      <?= $entry['sign_out_time'] ? date('Y-m-d H:i', strtotime($entry['sign_out_time'])) : '<span class="text-danger">Pending</span>' ?>
                    </td>
                    <td>
                      <?php if (!$entry['sign_out_time']): ?>
                        <form method="POST">
                          <input type="hidden" name="sign_out_id" value="<?= $entry['id'] ?>">
                          <button type="submit" class="btn btn-sm btn-signout">Sign Out</button>
                        </form>
                      <?php else: ?>
                        <span class="text-success">✔ Done</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="6">No entries found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Gallery -->
  <hr class="my-5">
  <div class="row image-gallery text-center">
    <div class="col-6 col-md-3 mb-3"><img src="images/ENGINEERING.jpg" alt="Engineering"></div>
    <div class="col-6 col-md-3 mb-3"><img src="images/image1.jpeg" alt="Security"></div>
    <div class="col-6 col-md-3 mb-3"><img src="images/image2.jpg" alt="Transport"></div>
    <div class="col-6 col-md-3 mb-3"><img src="images/image3.webp" alt="Logistics"></div>
  </div>
</div>

</body>
</html>
