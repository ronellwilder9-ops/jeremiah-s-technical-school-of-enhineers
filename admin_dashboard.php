<?php
session_start();
require_once "config/db.php";

// Redirect non-admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Kenya Power</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f7fb;
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background-color: #004b87;
    }

    .navbar-brand {
      color: white !important;
      font-weight: bold;
      font-size: 1.1rem;
    }

    .navbar-brand img {
      height: 35px;
      margin-right: 10px;
    }

    .navbar-toggler {
      border: none;
      color: white;
    }

    .nav-link, .dropdown-item {
      color: white !important;
    }

    .logout-btn {
      background-color: #dc3545;
      color: white !important;
      padding: 6px 14px;
      border-radius: 5px;
    }

    .dashboard-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.08);
      padding: 1.5rem;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    }

    .dashboard-card i {
      font-size: 2.5rem;
      color: #004b87;
      margin-bottom: 12px;
    }

    .section-title {
      margin-top: 60px;
      margin-bottom: 20px;
      font-weight: bold;
      color: #004b87;
      border-bottom: 2px solid #004b87;
      padding-bottom: 10px;
    }

    @media (max-width: 576px) {
      .dashboard-card {
        padding: 1rem;
      }

      .navbar-brand-title {
        font-size: 0.95rem;
      }

      .logout-btn {
        display: block;
        width: 100%;
        text-align: center;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/logo.png" alt="Logo">
      <span class="navbar-brand-title">Kenya Power - Admin Panel</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span><i class="fas fa-bars"></i></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
        <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cogs"></i> Settings</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Dashboard -->
<div class="container mt-5">

  <!-- General Dashboard Section -->
  <h4 class="section-title">General Dashboard</h4>
  <div class="row g-4 justify-content-center">

    <div class="col-md-4">
      <a href="vehicle_entries.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-car-side"></i>
        <h5>Manage Vehicle Entries</h5>
        <p class="text-muted">View & Export Service Logs</p>
      </a>
    </div>

    <div class="col-md-4">
      <a href="staff_manager.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-users-gear"></i>
        <h5>Manage Staff</h5>
        <p class="text-muted">Add, Verify & Remove Staff</p>
      </a>
    </div>

    <div class="col-md-4">
      <a href="reports.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-chart-line"></i>
        <h5>Reports & Analytics</h5>
        <p class="text-muted">Performance Reports & Graphs</p>
      </a>
    </div>

  </div>

  <!-- Body Shop Department -->
  <h4 class="section-title">Body Shop Department</h4>
  <div class="row g-4 justify-content-center">

    <div class="col-md-4">
      <a href="panel_beating.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-hammer"></i>
        <h5>Panel Beating</h5>
        <p class="text-muted">Vehicle Body Repair Services</p>
      </a>
    </div>

    <div class="col-md-4">
      <a href="welding.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-tools"></i>
        <h5>Welding Section</h5>
        <p class="text-muted">Structural Fixes & Reinforcement</p>
      </a>
    </div>

    <div class="col-md-4">
      <a href="spray_painting.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-spray-can"></i>
        <h5>Spray Painting</h5>
        <p class="text-muted">Automobile Finishing & Coating</p>
      </a>
    </div>

  </div>

  <!-- Additional Management -->
  <h4 class="section-title">Advanced Management</h4>
  <div class="row g-4 justify-content-center">

    <div class="col-md-4">
      <a href="assets.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-warehouse"></i>
        <h5>Asset Management</h5>
        <p class="text-muted">Monitor and Manage Company Assets</p>
      </a>
    </div>

    <div class="col-md-4">
      <a href="attendance.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-calendar-check"></i>
        <h5>Staff Attendance</h5>
        <p class="text-muted">Track and Analyze Staff Attendance</p>
      </a>
    </div>

    <div class="col-md-4">
      <a href="system_logs.php" class="dashboard-card text-decoration-none text-dark d-block">
        <i class="fas fa-server"></i>
        <h5>Sy
