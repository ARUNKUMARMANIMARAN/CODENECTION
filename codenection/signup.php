<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>SafeSpace — Signup</title>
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
      width: 340px;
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
  </style>
</head>
<body>
  <div class="card">
    <h2>Sign Up</h2>
    <form method="post" action="login.php">
      <div class="form-field">
        <input type="text" name="fullname" placeholder="Full Name" required>
      </div>
      <div class="form-field">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="form-field">
        <input type="email" name="email" placeholder="Email" required>
      </div>
      <div class="form-field">
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button class="btn" type="submit">Create Account</button>
    </form>
    <div class="muted">Already have an account? <a href="login.php">Login</a></div>
  </div>
</body>
</html>