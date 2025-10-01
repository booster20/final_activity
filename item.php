<?php
// dashboard.php
session_start();

// Just for demo, set username manually if not logged in
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = "User"; // Change this if you have login system
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0c1524ff, #939ba7ff);
      display: flex;
      flex-direction: column;
    }

    /* Navbar styling */
    .navbar {
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .navbar .nav-link {
      transition: color 0.3s ease;
    }
    .navbar .nav-link:hover {
      color: #00d4ff !important;
    }

    /* Content area */
    .content {
      flex: 1;
      padding: 40px 20px;
    }

    /* Glassmorphism cards */
    .glass-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 15px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.3);
      padding: 30px;
      color: #fff;
      animation: fadeInUp 0.8s ease;
    }

    /* Table styling with vertical lines */
    .table {
      color: #fff;
      background: transparent;
      border-radius: 12px;
      overflow: hidden;
    }
    .table thead {
      background: rgba(0, 212, 255, 0.15);
      color: #fff;
    }
    .table tbody tr {
      background: rgba(255, 255, 255, 0.07);
      transition: background 0.3s ease;
    }
    .table tbody tr:hover {
      background: rgba(0, 212, 255, 0.2);
    }
    .table td, .table th {
      border-color: rgba(255,255,255,0.25);
      border-right: 1px solid rgba(255,255,255,0.25); /* vertical lines */
    }
    .table td:last-child, .table th:last-child {
      border-right: none; /* remove last divider */
    }

    /* Force Name column left-aligned closer to the edge */
    .table td.name-col, 
    .table th.name-col {
      text-align: left;
      padding-left: 0px !important; /* move text all the way left */
    }

    /* Buttons */
    .btn-edit {
      background-color: #00c4ff;
      color: #fff;
    }
    .btn-edit:hover {
      background-color: #009acd;
      color: #fff;
    }
    .btn-delete {
      background-color: #e63946;
      color: #fff;
    }
    .btn-delete:hover {
      background-color: #b71c1c;
      color: #fff;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">DAY WEBSITE</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="dashboard.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Items</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="content container">
    <!-- Welcome Card -->
    <div class="glass-card mb-4 text-center">
      <h1 class="fw-bold mb-3">Welcome ⭐ <?= htmlspecialchars($username) ?>!</h1>
      <p class="lead">You are now logged in to your dashboard</p>
    </div>

    <!-- Items Card -->
    <div class="glass-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Items</h4>
        <a href="#" class="btn btn-success">+ Add Item</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th class="text-center">ID</th>
              <th class="name-col">Name</th> <!-- custom class -->
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">1</td>
              <td class="name-col">Sample Item</td>
              <td class="text-end">
                <button class="btn btn-sm btn-edit me-1">Edit</button>
                <button class="btn btn-sm btn-delete">Delete</button>
              </td>
            </tr>
            <tr>
              <td class="text-center">2</td>
              <td class="name-col">Another Item</td>
              <td class="text-end">
                <button class="btn btn-sm btn-edit me-1">Edit</button>
                <button class="btn btn-sm btn-delete">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
