<?php
// resources.php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = ['name'=>'Arun Kumar'];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SafeSpace — Resources</title>
  <style>
    body {
      font-family: Inter, system-ui, Arial;
      background: #f7fafc;
      margin: 0;
      padding: 24px;
    }

    .wrap {
      max-width: 980px;
      margin: 0 auto;
    }

    .top {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    h1 {
      margin: 0;
    }

    .search {
      margin-top: 12px;
      display: flex;
      gap: 8px;
    }

    input[type="search"] {
      flex: 1;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 16px;
      margin-top: 16px;
    }

    .card {
      background: #fff;
      border-radius: 10px;
      padding: 14px;
      box-shadow: 0 10px 30px rgba(2, 6, 23, 0.05);
    }

    .res-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 10px;
      border-bottom: 1px dashed #eef2f7;
    }

    .res-item:last-child {
      border-bottom: 0;
    }

    .res-icon {
      width: 48px;
      height: 48px;
      border-radius: 8px;
      background: #eef2ff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
    }

    .muted {
      color: #64748b;
      font-size: 13px;
    }

    .btn {
      background: #0b6cf6;
      color: white;
      padding: 8px 12px;
      border-radius: 8px;
      border: 0;
      cursor: pointer;
    }

    .side {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .srch-empty {
      color: #94a3b8;
      padding: 20px;
      text-align: center;
    }

    .hidden {
      display: none;
    }

    .form-field {
      margin-bottom: 10px;
    }

    .form-field input {
      width: 100%;
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #e6eef9;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <div>
        <h1>Safety Resources</h1>
        <div class="muted">Curated guides and quick-training for campus safety</div>
      </div>
      <div>
        <a class="btn" href="home.php">← Back to Dashboard</a>
      </div>
    </div>

    <div class="search">
      <input id="q" type="search" placeholder="Search resources (first aid, night, self-defense)..." aria-label="Search resources">
      <button id="searchBtn" class="btn">Search</button>
    </div>

    <div class="grid">
      <div>
        <div class="card" id="resourcesList" role="list">
          <!-- Empty initially, resources added dynamically -->
        </div>
        <div style="margin-top:10px">
          <button id="addBtn" class="btn">+</button>
        </div>

        <!-- Admin ID check -->
        <div id="adminBox" class="card hidden" style="margin-top:10px">
          <h3>Enter Admin ID</h3>
          <div class="form-field">
            <input id="adminId" placeholder="Enter Admin ID">
          </div>
          <button id="checkAdmin" class="btn">Next</button>
        </div>

        <!-- Add Resource Form -->
        <div id="addForm" class="card hidden" style="margin-top:10px">
          <h3>Add New Resource</h3>
          <div class="form-field">
            <input id="resId" placeholder="Resource ID">
          </div>
          <div class="form-field">
            <input id="resName" placeholder="Resource Name">
          </div>
          <div class="form-field">
            <input id="resFile" type="file">
          </div>
          <button id="saveRes" class="btn">Save</button>
        </div>
      </div>

      <aside>
        <div class="card side">
          <div>
            <h3 style="margin:0">Request Workshop</h3>
            <div class="muted">Ask for a safety bootcamp (first aid / self defense)</div>
            <div style="margin-top:8px">
              <input id="wsTopic" placeholder="Workshop topic e.g., First Aid" style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6eef9">
              <button id="reqBtn" class="btn" style="margin-top:8px">Request Workshop</button>
            </div>
          </div>

          <div>
            <h3 style="margin:8px 0 0 0">Accessibility</h3>
            <div class="muted">Text to Speech</div>
            <div style="margin-top:8px">
              <button onclick="readAll()" class="btn">Read this page</button>
            </div>
          </div>

          <div>
            <h3 style="margin:8px 0 0 0">Quick Links</h3>
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:8px">
              <a href="map.php" class="muted">Campus safety map</a>
              <a href="report_center.php" class="muted">Report Incident</a>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>

  <script>
    const list = document.getElementById('resourcesList');
    const addBtn = document.getElementById('addBtn');
    const adminBox = document.getElementById('adminBox');
    const addForm = document.getElementById('addForm');

    addBtn.addEventListener('click', ()=> {
      adminBox.classList.toggle('hidden');
    });

    document.getElementById('checkAdmin').addEventListener('click', ()=> {
      const entered = document.getElementById('adminId').value.trim();
      if(entered === 'ARUN#123'){
        adminBox.classList.add('hidden');
        addForm.classList.remove('hidden');
      } else {
        alert('Invalid Admin ID');
      }
    });

    document.getElementById('saveRes').addEventListener('click', ()=> {
      const id = document.getElementById('resId').value.trim();
      const name = document.getElementById('resName').value.trim();
      const fileInput = document.getElementById('resFile');
      if(!id || !name || !fileInput.files[0]){
        alert('Please fill all fields and upload a file');
        return;
      }
      const newDiv = document.createElement('div');
      newDiv.className = 'res-item';
      newDiv.innerHTML = `
        <div class="res-icon">${name.charAt(0).toUpperCase()}</div>
        <div style="flex:1">
          <div style="display:flex;justify-content:space-between">
            <div>
              <strong>${name}</strong>
              <div class="muted">Uploaded resource</div>
            </div>
            <div style="text-align:right">
              <button class="btn" onclick="alert('Open resource: ${name}')">Open</button>
            </div>
          </div>
        </div>`;
      list.appendChild(newDiv);

      // reset form
      document.getElementById('resId').value='';
      document.getElementById('resName').value='';
      document.getElementById('resFile').value='';
      addForm.classList.add('hidden');
      alert('Resource added successfully');
    });

    // keep search functional (works on added items too)
    document.getElementById('searchBtn').addEventListener('click', doSearch);
    document.getElementById('q').addEventListener('keydown', (e)=>{ if(e.key==='Enter') doSearch() });

    function doSearch(){
      const q = document.getElementById('q').value.trim().toLowerCase();
      const items = Array.from(document.querySelectorAll('.res-item'));
      let shown = 0;
      items.forEach(it=>{
        const title = (it.querySelector('strong')?.textContent || '').toLowerCase();
        if(q===''||title.includes(q)){
          it.style.display='flex';
          shown++;
        } else it.style.display='none';
      });
      if(shown===0){
        list.innerHTML = '<div class="srch-empty">No results. Try another keyword.</div>';
      }
    }

    // Text to speech
    function readAll(){
      const text = Array.from(document.querySelectorAll('.res-item strong'))
        .map(n=>n.textContent).join('. ');
      if(!('speechSynthesis' in window)){ 
        alert('No TTS in this browser'); 
        return; 
      }
      const u = new SpeechSynthesisUtterance(text);
      speechSynthesis.speak(u);
    }

    document.getElementById('reqBtn').addEventListener('click', async ()=>{
      const topic = document.getElementById('wsTopic').value.trim();
      if(!topic){ alert('Please enter a topic for the workshop'); return; }
      const payload = {topic:topic, user: '<?=addslashes($_SESSION['user']['name'])?>'};
      try {
        const r = await fetch('request_training.php', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body: JSON.stringify(payload)
        });
        const j = await r.json();
        if(j.success) alert('Request sent — organizers will follow up');
        else alert('Failed: '+(j.message||'unknown'));
      } catch(e){ alert('Network error'); }
    });
  </script>
</body>
</html>