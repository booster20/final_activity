<?php
// Registration form processing
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($first && $last && $username && $password) {
        $message = "✅ Registration successful! Welcome, $first $last.";
    } else {
        $message = "⚠️ Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      height: 100vh;
      background: linear-gradient(135deg, #0c1524ff, #939ba7ff);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>
  <div class="card bg-white p-4" style="max-width:450px; width:100%;">
    <h2 class="text-center mb-4 fw-bold">Register</h2>
    
    <?php if ($message): ?>
      <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <form method="POST">
      <div class="mb-3">
        <input type="text" class="form-control form-control-lg" name="first_name" placeholder="First Name" required>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control form-control-lg" name="last_name" placeholder="Last Name" required>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control form-control-lg" name="username" placeholder="Username" required>
      </div>
      <div class="mb-3">
        <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-success btn-lg w-100">Register</button>
    </form>
    
    <div class="text-center mt-3">
      <a href="login.php" class="text-decoration-none">Already have an account? Log in</a>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
