<?php
// home.php
session_start();
// simple demo user
if (!isset($_SESSION['user'])) {
    // default demo user
    $_SESSION['user'] = ['name' => 'Arun Kumar', 'role' => 'Student', 'faculty'=>'FSKTM'];
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SafeSpace — Home</title>
  <style>
    :root{
      --bg:#f5f7fb; --card:#fff; --accent:#0b6cf6; --danger:#f44336; --muted:#6b7280;
      --glass: rgba(255,255,255,0.6);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
      
    body{
        margin:0;
        background:linear-gradient(180deg,#e9f0ff 0%,var(--bg) 100%);
        min-height:100vh;
        }
      
    .container{
        max-width:1100px;
        margin:28px auto;
        padding:18px;
        }
      
    .top{
        display:flex;
        align-items:center;
        justify-content:space-between;gap:12px;
        }
      
    .brand{
          display:flex;
          gap:12px;
          align-items:center;
          }
      
    .logo{
         width:56px;
         height:56px;
         border-radius:10px;
         background:linear-gradient(135deg,var(--accent),#3ac3ff);
         display:flex;align-items:center;
         justify-content:center;
         color:white;font-weight:700 
         }
      
    h1{
        margin:0;
        font-size:20px
      }
      
    .card{
          background:var(--card);
          border-radius:12px;
          padding:16px;
          box-shadow:0 6px 20px rgba(18,38,63,0.06);
          margin-top:16px
         }
      
    .grid{
          display:grid;
          grid-template-columns:1fr 320px;
          gap:16px;margin-top:16px
         }
      
    .sos {
         display:flex;
         flex-direction:column;
         align-items:center;
         justify-content:center;
         padding:24px;border-radius:12px
        }
      
    .sos button{
        background:var(--danger);
        border:0;color:white;
        padding:16px 24px;
        border-radius:10px;
        font-weight:700;font-size:18px;
        cursor:pointer;
        box-shadow:0 6px 18px rgba(244,67,54,0.25)
      }
      
    .quick{
        display:flex;
        flex-wrap:wrap;gap:10px;
        margin-top:12px
      }
      
    .quick .btn{
        background:var(--glass);
        padding:10px 12px;
        border-radius:8px;
        cursor:pointer;
        border:1px solid rgba(0,0,0,0.04)
      }
      
    .map{
        height:300px;
        border-radius:10px;
        overflow:hidden;
        border:1px solid rgba(0,0,0,0.06)
      }
      
    .alerts{
        max-height:220px;
        overflow:auto
      }
      
    .alert-item{
        padding:10px;
        border-bottom:1px dashed #eee;
        font-size:14px;
        color:var(--muted)
      }
      
    .footer-note{
        font-size:13px;
        color:var(--muted);
        margin-top:12px
      }
      
    @media (max-width:880px){
    .grid{
        grid-template-columns:1fr;
        }
    .logo{
        width:48px;height:48px
        }
      }
      
    .toast{
        position:fixed;
        right:20px;bottom:20px;
        background:#111;
        color:white;
        padding:12px 16px;
        border-radius:8px;
        box-shadow:0 8px 30px rgba(2,6,23,.4);display:none
      }
      
    .contacts{
        display:flex;
        flex-direction:column;
        gap:8px
      }
      
    .contact{
        display:flex;
        align-items:center;
        gap:10px
      }
      
    .contact .avatar{
        width:40px;
        height:40px;
        border-radius:50%;
        background:#eee;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:700
      }
      
    .muted{
        color:var(--muted);
        font-size:13px
      }
      
    .link{
        color:var(--accent);
        text-decoration:none;
        font-weight:600
      }
      
    .meta{
        font-size:13px;
        color:var(--muted)
      }
      
  </style>
</head>
<body>
  <div class="container">
    <div class="top">
      <div class="brand">
        <div class="logo">SS</div>
        <div>
          <h1>SafeSpace — Campus Dashboard</h1>
          <div class="meta">Welcome back, <strong><?= htmlspecialchars($user['name']) ?></strong> — <?= htmlspecialchars($user['faculty']) ?></div>
        </div>
      </div>
      <div style="text-align:right">
        <div class="muted">Connected: <strong>Campus Security</strong></div>
        <div style="margin-top:6px"><a class="link" href="profile.php">Profile & Settings</a></div>
      </div>
    </div>

    <div class="grid">
      <div>
        <div class="card sos" role="region" aria-label="Emergency panel">
          <h2 style="margin:0 0 8px 0">Emergency — One Tap SOS</h2>
          <p class="muted">Press SOS to alert campus security with your live location and call for immediate help.</p>
          <div style="margin-top:12px;">
            <button id="sosBtn" aria-label="Send SOS">⚠️ SEND SOS</button>
          </div>
          <div class="quick" style="width:100%;justify-content:center;">
            <div class="btn" role="button" tabindex="0" id="silentToggle">Silent Mode: <strong id="silentText">Off</strong></div>
            <div class="btn" onclick="location.href='contact_page.php'">Quick Contacts</div>
            <div class="btn" onclick="location.href='resources.php'">Safety Resources</div>
            <div class="btn" onclick="location.href='announcement.php'">Announcements</div>
          </div>
          <div class="footer-note">Tip: Use silent mode if someone is nearby and you need discreet help.</div>
        </div>

        <div class="card" style="margin-top:12px">
          <h3 style="margin:0 0 8px 0">Live Campus Map — Safe Zones</h3>
          <div class="map" role="application" aria-label="Campus map placeholder">
            <!-- For prototype we use an embedded OpenStreetMap iframe or placeholder -->
            <iframe src="https://www.openstreetmap.org/export/embed.html" style="width:100%;height:100%;border:0"></iframe>
          </div>
        </div>

        <div class="card" style="margin-top:12px">
          <h3 style="margin:0 0 8px 0">Recent Safety Tips</h3>
          <ul>
            <li>Always share your live location when walking at night.</li>
            <li>Stick to well-lit routes and use campus shuttle spots.</li>
            <li>Report suspicious persons using the Report Center.</li>
          </ul>
        </div>
      </div>

      <aside>
        <div class="card">
          <h3 style="margin:0 0 8px 0">Quick Contacts</h3>
          <div class="contacts">
            <div class="contact"><div class="avatar">CS</div><div><strong>Campus Security</strong><div class="muted">24/7 • 03-555-1234</div></div></div>
            <div class="contact"><div class="avatar">HM</div><div><strong>Health Center</strong><div class="muted">08:00 - 22:00 • 03-555-2222</div></div></div>
            <div class="contact"><div class="avatar">EM</div><div><strong>Emergency (Nation)</strong><div class="muted">Police • 999</div></div></div>
          </div>
        </div>

        <div class="card" style="margin-top:12px">
          <h3 style="margin:0 0 8px 0">Alerts & Announcements</h3>
          <div class="alerts" id="alertsList" aria-live="polite">
            <div class="alert-item">No active campus-wide alerts. You're safe.</div>
          </div>
        </div>

        <div class="card" style="margin-top:12px">
          <h3 style="margin:0 0 8px 0">Safety Score</h3>
          <div style="font-size:20px"><strong>86%</strong></div>
          <div class="muted">Based on reported incidents & safe zone coverage.</div>
        </div>
      </aside>
    </div>
  </div>

  <div class="toast" id="toast">Sent</div>

  <script>
    // small helper
    function showToast(msg){
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.style.display='block';
      setTimeout(()=>t.style.display='none',2500);
    }

    let silent=false;
    document.getElementById('silentToggle').addEventListener('click', ()=> {
      silent = !silent;
      document.getElementById('silentText').textContent = silent ? 'On' : 'Off';
    });

    document.getElementById('sosBtn').addEventListener('click', async ()=>{
      const ok = confirm('Send SOS to campus security with your live location?');
      if(!ok) return;
      showToast('Locating...');
      // get geolocation
      if(!navigator.geolocation){
        alert('Geolocation not supported in your browser.');
        return;
      }
      navigator.geolocation.getCurrentPosition(async (pos)=>{
        const payload = {
          lat: pos.coords.latitude,
          lon: pos.coords.longitude,
          silent: silent?1:0,
          note: 'SOS from SafeSpace prototype'
        };
        try {
          const resp = await fetch('send_alert.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify(payload)
          });
          const data = await resp.json();
          if(data.success){
            showToast('SOS sent to campus security.');
            // append to alerts
            const node = document.createElement('div');
            node.className = 'alert-item';
            node.textContent = 'SOS sent — campus security notified ('+new Date().toLocaleTimeString()+')';
            document.getElementById('alertsList').prepend(node);
          } else {
            alert('Failed to send SOS: '+(data.message||'unknown'));
          }
        } catch (e){
          alert('Network error: '+e.message);
        }
      }, (err)=>{
        alert('Location error: '+err.message);
      }, {enableHighAccuracy:true, timeout:8000});
    });

    function openContacts(){
      alert('Open quick contacts: Campus Security • Health center • Helpline');
    }
  </script>
</body>
</html>