<?php
// profile.php
session_start();
if (!isset($_SESSION['user'])) $_SESSION['user'] = ['name'=>'Arun Kumar','role'=>'Student','faculty'=>'FSKTM'];
$profileFile = 'profiles.json';
$profileData = [];
if (file_exists($profileFile)) {
    $json = file_get_contents($profileFile);
    $all = json_decode($json,true);
    if (is_array($all)) {
        $profileData = $all[$_SESSION['user']['name']] ?? [];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>SafeSpace — Profile</title>
<style>
  body {
    font-family: Inter, system-ui, Arial;
    background: #f4f6fb;
    margin: 0;
    padding: 20px;
  }

  .wrap {
    max-width: 820px;
    margin: 0 auto;
  }

  .card {
    background: #fff;
    padding: 16px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(2, 6, 23, 0.06);
  }

  form {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 16px;
  }

  label {
    font-size: 13px;
    color: #334155;
  }

  input,
  select,
  textarea {
    width: calc(100% - 8px); /* reduced width for spacing */
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #e6eef9;
    margin-top: 6px;
  }

  .avatar {
    width: 100%;
    height: 200px;
    border-radius: 8px;
    background: #eef2ff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
  }

  .btn {
    background: #0b6cf6;
    color: white;
    padding: 10px 12px;
    border-radius: 8px;
    border: 0;
    cursor: pointer;
  }

  .muted {
    color: #64748b;
    font-size: 13px;
  }

  @media (max-width: 860px) {
    form {
      grid-template-columns: 1fr;
    }
  }

  /* Toast style */
  .toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #0b6cf6;
    color: #fff;
    padding: 12px 16px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    z-index: 9999;
    font-size: 14px;
    animation: fadein .4s;
  }

  @keyframes fadein {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>
  <div class="wrap">
    <h1>Profile & Settings</h1>
    <div class="muted">Manage your emergency contacts, accessibility preferences, and profile details.</div>
    <div style="height:12px"></div>
    <div class="card">
      <form id="profileForm" method="post" action="save_profile.php" enctype="multipart/form-data" aria-label="Profile form">
        <div>
          <label>Full name
            <input name="fullname" required value="<?=htmlspecialchars($profileData['fullname'] ?? $_SESSION['user']['name'])?>">
          </label>

          <label style="margin-top:12px">Role / Position
            <input name="role" value="<?=htmlspecialchars($profileData['role'] ?? $_SESSION['user']['role'])?>">
          </label>

          <label style="margin-top:12px">Faculty
            <input name="faculty" value="<?=htmlspecialchars($profileData['faculty'] ?? ($_SESSION['user']['faculty'] ?? ''))?>">
          </label>

          <label style="margin-top:12px">Emergency Contact (Primary)
            <input name="em1" placeholder="Name - Phone" value="<?=htmlspecialchars($profileData['em1'] ?? '')?>">
          </label>

          <label style="margin-top:12px">Emergency Contact (Secondary)
            <input name="em2" placeholder="Name - Phone" value="<?=htmlspecialchars($profileData['em2'] ?? '')?>">
          </label>

          <label style="margin-top:12px">Accessibility Notes
            <textarea name="access" rows="3"><?=htmlspecialchars($profileData['access'] ?? '')?></textarea>
          </label>

          <div style="margin-top:12px">
            <label>
              <input type="checkbox" name="silent_sos" <?=(!empty($profileData['silent_sos'])?'checked':'')?>/> Enable silent SOS by default
            </label>
          </div>

          <div style="margin-top:14px">
            <button class="btn" type="submit">Save Profile</button>
            <a href="home.php" style="margin-left:8px" class="muted">Cancel</a>
          </div>
        </div>

        <aside>
          <div class="avatar">
            <?php if(!empty($profileData['avatar'])): ?>
              <img src="<?=htmlspecialchars($profileData['avatar'])?>" style="max-width:100%;border-radius:8px"/>
            <?php else: ?>
              <div style="text-align:center">
                <div style="font-size:28px"><?=htmlspecialchars(substr($profileData['fullname'] ?? $_SESSION['user']['name'],0,1))?></div>
                <div class="muted">No photo</div>
              </div>
            <?php endif; ?>
          </div>

          <label style="margin-top:12px">Upload profile image
            <input type="file" name="avatar" accept="image/*">
          </label>

          <div style="margin-top:12px">
            <h4 style="margin:0">Account</h4>
            <div class="muted" style="margin-top:6px">
              Logged in as <strong><?=htmlspecialchars($_SESSION['user']['name'])?></strong>
            </div>
          </div>
        </aside>
      </form>
    </div>
  </div>

  <script>
  // Show toast if redirected after save
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get("saved") === "1") {
    showToast("Profile saved successfully!");
  }

  function showToast(msg) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
  }
</script>
</body>
</html>