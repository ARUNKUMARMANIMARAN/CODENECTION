<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Hardcoded login details
    if ($username === 'ARUN' && $password === 'Arun012') {
        $_SESSION['user'] = ['name'=>'Arun Kumar','role'=>'Student','faculty'=>'FSKTM'];
        header("Location: home.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>SafeSpace — Login</title>
  <style>
    body {
      font-family: Inter, system-ui, Arial;
      background: #f7fafc;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(2,6,23,0.1);
      width: 320px;
    }
    h2 { margin: 0 0 16px 0; text-align: center; }
    .form-field { margin-bottom: 12px; }
    .form-field input {
      width: 95%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
    }
    .btn {
      width: 100%;
      background: #0b6cf6;
      color: #fff;
      padding: 10px;
      border-radius: 8px;
      border: 0;
      cursor: pointer;
    }
    .muted { text-align: center; font-size: 13px; margin-top: 10px; }
    .error { color: red; font-size: 13px; margin-bottom: 10px; text-align:center; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>
    <?php if (!empty($error)): ?>
      <div class="error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post">
      <div class="form-field">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="form-field">
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button class="btn" type="submit">Login</button>
    </form>
    <div class="muted">Don’t have an account? <a href="signup.php">Sign up</a></div>
  </div>
</body>
</html>