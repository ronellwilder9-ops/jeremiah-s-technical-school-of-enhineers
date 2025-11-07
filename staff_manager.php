<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Add Staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (username, password, role, verified) VALUES (?, ?, 'staff', 0)");
    try {
        $stmt->execute([$username, $password]);
        $message = "✅ Staff member added successfully! (Awaiting Verification)";
    } catch (PDOException $e) {
        $message = "❌ Error: Username may already exist.";
    }
}

// Delete Staff
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'staff'");
    $stmt->execute([$_GET['delete']]);
    $message = "✅ Staff member removed.";
}

// Verify / Unverify
if (isset($_GET['verify'])) {
    $id = intval($_GET['verify']);
    $stmt = $conn->prepare("UPDATE users SET verified = 1 WHERE id = ? AND role = 'staff'");
    $stmt->execute([$id]);
    $message = "✅ Staff verified.";
}
if (isset($_GET['unverify'])) {
    $id = intval($_GET['unverify']);
    $stmt = $conn->prepare("UPDATE users SET verified = 0 WHERE id = ? AND role = 'staff'");
    $stmt->execute([$id]);
    $message = "✅ Staff unverified.";
}

// Fetch Staff
$staff = $conn->query("SELECT * FROM users WHERE role = 'staff' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Staff - Kenya Power</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="refresh" content="15"> <!-- auto-refresh every 15 seconds -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f7fa;
    }
    .container-box {
      background: white;
      padding: 2rem;
      margin-top: 2rem;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .navbar-brand {
      font-weight: bold;
      color: white;
    }
    .logout-btn {
      background-color: #dc3545;
      color: white !important;
      padding: 0.5rem 1rem;
      border-radius: 6px;
    }
    .nav-link {
      color: white !important;
    }
    .navbar-toggler {
      background-color: rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Kenya Power Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="admin_dashboard.php" class="nav-link">⬅ Dashboard</a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link logout-btn">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container container-box">
  <h3 class="mb-4 text-center">👤 Staff Management</h3>

  <?php if ($message): ?>
    <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <!-- Add Staff Form -->
  <form method="POST" class="row g-3 mb-4">
    <div class="col-md-4">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>
    <div class="col-md-4">
      <input type="password" name="password" class="form-control" placeholder="Temporary Password" required>
    </div>
    <div class="col-md-4">
      <button name="add_staff" class="btn btn-primary w-100">Add Staff</button>
    </div>
  </form>

  <!-- Staff Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($staff)): ?>
          <?php foreach ($staff as $row): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td>
                <?php
                  $onlineStatus = '<span class="badge bg-secondary">Offline</span>';
                  if ($row['last_active']) {
                      $lastActive = strtotime($row['last_active']);
                      if (time() - $lastActive <= 300) { // 5 min
                          $onlineStatus = '<span class="badge bg-success">Online</span>';
                      }
                  }
                  echo $row['verified'] ? '<span class="badge bg-primary">Verified</span> ' : '<span class="badge bg-warning text-dark">Pending</span> ';
                  echo $onlineStatus;
                ?>
              </td>
              <td>
                <?php if ($row['verified']): ?>
                  <a href="?unverify=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">Unverify</a>
                <?php else: ?>
                  <a href="?verify=<?= $row['id'] ?>" class="btn btn-sm btn-success">Verify</a>
                <?php endif; ?>
                <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this staff?')">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4">No staff accounts available.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
