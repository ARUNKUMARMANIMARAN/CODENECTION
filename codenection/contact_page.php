<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = ['name' => 'Arun Kumar', 'role' => 'Student', 'faculty' => 'FSKTM'];
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SafeSpace — Emergency Contacts</title>
  <style>
    :root{
      --bg:#f5f7fb; --card:#fff; --accent:#0b6cf6; --danger:#f44336; --muted:#6b7280;
      --success:#16a34a; --warning:#f59e0b;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
    }
    body{
      margin:0;
      background:linear-gradient(180deg,#e9f0ff 0%,var(--bg) 100%);
      min-height:100vh;
      color:#111;
    }
    .container{
      max-width:960px;
      margin:28px auto;
      padding:18px;
    }
    .top{
      display:flex;align-items:center;justify-content:space-between;gap:12px;
    }
    .brand{display:flex;gap:12px;align-items:center;}
    .logo{
      width:56px;height:56px;border-radius:10px;
      background:linear-gradient(135deg,var(--accent),#3ac3ff);
      display:flex;align-items:center;justify-content:center;
      color:white;font-weight:700;font-size:18px
    }
    h1{margin:0;font-size:22px}
    h2{margin:0 0 8px 0;font-size:18px}
    .card{
      background:var(--card);border-radius:12px;padding:20px;
      box-shadow:0 6px 20px rgba(18,38,63,0.06);margin-top:20px
    }
    .section-title{
      font-size:16px;font-weight:600;margin:18px 0 10px 0;color:#111;
      border-bottom:2px solid #e5e7eb;padding-bottom:4px
    }
    .contact-list{display:flex;flex-direction:column;gap:14px;}
    .contact{
      display:flex;align-items:center;justify-content:space-between;
      gap:12px;padding:14px 16px;border:1px solid #eee;
      border-radius:10px;transition:all 0.2s;
      background:#fafafa
    }
    .contact:hover{background:#f0f6ff;border-color:var(--accent)}
    .avatar{
      width:48px;height:48px;border-radius:50%;background:#e5e7eb;
      display:flex;align-items:center;justify-content:center;font-weight:700;color:#111
    }
    .info{flex:1}
    .name{font-weight:600}
    .muted{color:var(--muted);font-size:13px}
    .actions a{
      padding:6px 10px;border-radius:6px;text-decoration:none;font-size:13px;
      font-weight:600;margin-left:4px;transition:background .2s;
      color:white
    }
    .call{background:var(--accent);}
    .call:hover{background:#0753bb;}
    .mail{background:var(--success);}
    .mail:hover{background:#0d7a32;}
    .link{color:var(--accent);text-decoration:none;font-weight:600}
    @media(max-width:720px){
      .logo{width:48px;height:48px;font-size:16px}
      .contact{flex-direction:column;align-items:flex-start}
      .actions{margin-top:8px}
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="top">
      <div class="brand">
        <div class="logo">SS</div>
        <div>
          <h1>SafeSpace — Emergency Contacts</h1>
          <div class="muted">Welcome, <strong><?= htmlspecialchars($user['name']) ?></strong> — <?= htmlspecialchars($user['faculty']) ?></div>
        </div>
      </div>
      <div style="text-align:right">
        <div><a class="link" href="home.php">⬅ Back to Home</a></div>
        <div style="margin-top:6px"><a class="link" href="profile.php">Profile & Settings</a></div>
      </div>
    </div>

    <div class="card">
      <h2>Emergency Contacts Directory</h2>
      <p class="muted">Use this page to reach campus security, health services, or national emergency hotlines. Click the call/email buttons for quick access.</p>

      <div class="section-title">📌 Campus Services</div>
      <div class="contact-list">
        <div class="contact">
          <div class="avatar">CS</div>
          <div class="info">
            <div class="name">Campus Security</div>
            <div class="muted">24/7 • 03-555-1234</div>
          </div>
          <div class="actions">
            <a href="tel:035551234" class="call">Call</a>
            <a href="mailto:security@campus.edu" class="mail">Email</a>
          </div>
        </div>
        <div class="contact">
          <div class="avatar">HC</div>
          <div class="info">
            <div class="name">Health Center</div>
            <div class="muted">08:00–22:00 • 03-555-2222</div>
          </div>
          <div class="actions">
            <a href="tel:035552222" class="call">Call</a>
            <a href="mailto:health@campus.edu" class="mail">Email</a>
          </div>
        </div>
      </div>

      <div class="section-title">🚨 National Hotlines</div>
      <div class="contact-list">
        <div class="contact">
          <div class="avatar">999</div>
          <div class="info">
            <div class="name">Police Emergency</div>
            <div class="muted">Nationwide Hotline • 999</div>
          </div>
          <div class="actions">
            <a href="tel:999" class="call">Call</a>
          </div>
        </div>
        <div class="contact">
          <div class="avatar">994</div>
          <div class="info">
            <div class="name">Fire & Rescue</div>
            <div class="muted">Nationwide Hotline • 994</div>
          </div>
          <div class="actions">
            <a href="tel:994" class="call">Call</a>
          </div>
        </div>
      </div>

      <div class="section-title">💙 Support Services</div>
      <div class="contact-list">
        <div class="contact">
          <div class="avatar">CL</div>
          <div class="info">
            <div class="name">Counseling Services</div>
            <div class="muted">Mon–Fri • 03-555-3333</div>
          </div>
          <div class="actions">
            <a href="tel:035553333" class="call">Call</a>
            <a href="mailto:counsel@campus.edu" class="mail">Email</a>
          </div>
        </div>
        <div class="contact">
          <div class="avatar">WL</div>
          <div class="info">
            <div class="name">Women’s Helpline</div>
            <div class="muted">Nationwide Support • 15999</div>
          </div>
          <div class="actions">
            <a href="tel:15999" class="call">Call</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</body>
</html>
