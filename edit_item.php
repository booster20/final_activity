<?php
// add_item.php
session_start();

// Just for demo, set username manually if not logged in
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = "User"; 
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Item</title>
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

    /* Glassmorphism card */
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

    label {
      font-weight: bold;
    }

    .btn-save {
      background-color: #00c4ff;
      color: #fff;
      transition: 0.3s;
    }
    .btn-save:hover {
      background-color: #009acd;
      color: #fff;
    }

    .btn-edit {
      background-color: #28a745; /* green */
      color: #fff;
      transition: 0.3s;
    }
    .btn-edit:hover {
      background-color: #218838; /* darker green */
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
            <a class="nav-link" href="dashboard.php">Dashboard</a>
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
    <div class="glass-card">
      <h2 class="fw-bold mb-4"> Edit Item</h2>
      <form method="POST" action="">
        <div class="mb-3">
          <label for="itemName" class="form-label">Item Name</label>
          <input type="text" class="form-control" id="itemName" name="item_name" placeholder="Enter item name" required>
        </div>
        <button type="submit" class="btn btn-save">Save</button>
        <button type="button" class="btn btn-edit ms-2">Edit</button>
        <a href="dashboard.php" class="btn btn-secondary ms-2">Cancel</a>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
