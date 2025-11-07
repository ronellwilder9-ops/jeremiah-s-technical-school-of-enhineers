<?php
session_start();
require_once "config/db.php";

// Redirect non-admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Add Entry
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_entry'])) {
    $vehicle_number = trim($_POST['vehicle_number']);
    $service_type = trim($_POST['service_type']);
    $entry_date = $_POST['entry_date'];
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO vehicle_entries (vehicle_number, service_type, entry_date, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$vehicle_number, $service_type, $entry_date, $description]);
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM vehicle_entries WHERE id = ?");
    $stmt->execute([$id]);
}

// Fetch Entries
$stmt = $conn->query("SELECT * FROM vehicle_entries ORDER BY entry_time DESC");
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Entries - Kenya Power</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f0f4f8;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar-brand {
      font-weight: bold;
      color: #fff;
    }
    .navbar {
      background-color: #004b87;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .form-label {
      font-weight: 600;
    }
    .table th {
      background-color: #004b87;
      color: white;
    }
    .btn-delete {
      color: white;
      background-color: #dc3545;
      border: none;
    }
    .btn-delete:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Kenya Power - Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="logout.php" class="nav-link text-white"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
          <a href="admin_dashboard.php" class="nav-link text-white"><i class="fas fa-sign-out-alt me-1"></i> Dashboard</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="mb-4 text-center">Admin Panel - Add or Delete Vehicle Entries</h3>

  <!-- Add Entry Form -->
  <div class="card mb-5">
    <div class="card-body">
      <h5 class="card-title mb-3">Add New Vehicle Entry</h5>
      <form method="POST" action="">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Vehicle Number</label>
            <input type="text" name="vehicle_number" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Service Type</label>
            <input type="text" name="service_type" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Date</label>
            <input type="date" name="entry_date" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
          </div>
          <div class="col-12 text-end">
            <button type="submit" name="add_entry" class="btn btn-primary">
              <i class="fas fa-plus-circle me-1"></i> Add Entry
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- List of Entries -->
  <div class="card">
    <div class="card-body">
      <h5 class="card-title mb-3">Existing Vehicle Entries</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Plate</th>
              <th>Department</th>
              <th>Entry time</th>
              <th>Exit time</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($entries)): ?>
              <?php foreach ($entries as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['id']) ?></td>
                  <td><?= htmlspecialchars($row['plate'] ?? $row['vehicle_number']) ?></td>
                  <td><?= htmlspecialchars($row['department'] ?? $row['service_type']) ?></td>
                  <td><?= htmlspecialchars($row['entry_time'] ?? $row['entry_date']) ?></td>
                  <td><?= htmlspecialchars($row['sign_out_time'] ?? '-') ?></td>
                  <td>
                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure you want to delete this entry?');">
                      <i class="fas fa-trash"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted">No entries found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
