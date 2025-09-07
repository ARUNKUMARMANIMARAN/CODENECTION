<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();


// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// session_start();

// // If no user session exists, create a demo user
// if (!isset($_SESSION['user'])) {
//     $_SESSION['user'] = ['name' => 'Arun Kumar', 'role' => 'Student', 'faculty' => 'FSKTM'];
// }

// Define the alerts data structure
$alerts = [
    [
        'id' => 1,
        'title' => 'Emergency Situation Reported',
        'description' => 'Report of suspicious activity near the Science Building. Please avoid the area until further notice. Security personnel are on site.',
        'type' => 'emergency',
        'status' => 'active',
        'date' => 'Today, 3:15 PM'
    ],
    [
        'id' => 2,
        'title' => 'Weather Advisory',
        'description' => 'Severe thunderstorm warning until 6:00 PM. Seek shelter if outdoors. Avoid open areas and do not take shelter under trees.',
        'type' => 'advisory',
        'status' => 'active',
        'date' => 'Today, 10:30 AM'
    ],
    [
        'id' => 3,
        'title' => 'Campus Safety App Update',
        'description' => 'New safety features have been added to the campus safety app, including live location sharing and quick emergency contact options.',
        'type' => 'info',
        'status' => 'resolved',
        'date' => 'September 3, 2025'
    ],
    [
        'id' => 4,
        'title' => 'Power Outage',
        'description' => 'Power outage reported in North Campus buildings. Emergency lighting is active. Crews are working to restore power.',
        'type' => 'emergency',
        'status' => 'resolved',
        'date' => 'Yesterday, 7:45 PM'
    ],
    [
        'id' => 5,
        'title' => 'Construction Advisory',
        'description' => 'Construction work near the Library until September 15. Alternate routes available. Please follow posted signage.',
        'type' => 'advisory',
        'status' => 'active',
        'date' => 'September 1, 2025'
    ],
    [
        'id' => 6,
        'title' => 'Self-Defense Workshop',
        'description' => 'Sign up for the campus self-defense workshop on September 10. Limited spots available. Register through the campus portal.',
        'type' => 'info',
        'status' => 'resolved',
        'date' => 'August 28, 2025'
    ]
];

// Get user info from session
$user = $_SESSION['user'];
$user_name = $user['name'];
$user_role = $user['role'];
$user_faculty = $user['faculty'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeSpace — Alerts & Announcements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            justify-content:space-between;
            gap:12px;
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
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-weight:700;
        }
        
        h1{
            margin:0;
            font-size:20px;
        }
        
        .card{
            background:var(--card);
            border-radius:12px;
            padding:16px;
            box-shadow:0 6px 20px rgba(18,38,63,0.06);
            margin-top:16px;
        }
        
        .grid{
            display:grid;
            grid-template-columns:1fr;
            gap:16px;
            margin-top:16px;
        }
        
        .muted{
            color:var(--muted);
            font-size:13px;
        }
        
        .link{
            color:var(--accent);
            text-decoration:none;
            font-weight:600;
        }
        
        .meta{
            font-size:13px;
            color:var(--muted);
        }
        
        .alert-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 2rem;
        }
        
        .alert-card {
            background: var(--card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(18,38,63,0.06);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .alert-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(18,38,63,0.1);
        }
        
        .alert-header {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .emergency .alert-header {
            background-color: var(--danger);
            color: white;
        }
        
        .advisory .alert-header {
            background: linear-gradient(135deg, #ff9b27, #ffad33);
            color: white;
        }
        
        .info .alert-header {
            background: linear-gradient(135deg, var(--accent), #3ac3ff);
            color: white;
        }
        
        .alert-icon {
            font-size: 1.5rem;
        }
        
        .alert-title {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .alert-body {
            padding: 20px;
        }
        
        .alert-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: var(--muted);
        }
        
        .alert-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background-color: #ffebe6;
            color: var(--danger);
        }
        
        .status-resolved {
            background-color: #e6f4ea;
            color: #0e7534;
        }
        
        .alert-content {
            margin-bottom: 20px;
            color: #444;
        }
        
        .alert-actions {
            display: flex;
            justify-content: space-between;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: var(--accent);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #0a5ed9;
        }
        
        .btn-secondary {
            background-color: var(--glass);
            color: var(--muted);
            border: 1px solid rgba(0,0,0,0.04);
        }
        
        .btn-secondary:hover {
            background-color: #e6eefd;
        }
        
        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 1rem;
            gap: 10px;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s;
            background: var(--glass);
            border: 1px solid rgba(0,0,0,0.04);
        }
        
        .tab.active {
            background: linear-gradient(135deg, var(--accent), #3ac3ff);
            color: white;
        }
        
        .tab:hover:not(.active) {
            background-color: #e6eefd;
        }
        
        .notification-settings {
            background-color: var(--card);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 6px 20px rgba(18,38,63,0.06);
        }
        
        .notification-settings h3 {
            margin-bottom: 15px;
            color: var(--accent);
        }
        
        .setting-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .setting-option {
            flex: 1;
            min-width: 200px;
        }
        
        .setting-option label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--muted);
        }
        
        .setting-option input[type="checkbox"] {
            width: 18px;
            height: 18px;
        }
        
        .no-alerts {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(18,38,63,0.06);
        }
        
        @media (max-width: 880px) {
            .alert-cards {
                grid-template-columns: 1fr;
            }
            
            .logo {
                width: 48px;
                height: 48px;
            }
            
            .tabs {
                flex-wrap: wrap;
            }
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        nav a {
            color: #35a793db;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background-color 0.3s;
            font-size: 14px;
        }
        
        nav a:hover, nav a.active {
            background-color: rgba(77, 222, 222, 0.41);
        }
        
        .page-title {
            margin: 2rem 0;
            text-align: center;
        }
        
        .page-title h2 {
            font-size: 1.8rem;
            color: #1a8cdc;
            margin-bottom: 0.5rem;
        }
        
        .page-title p {
            color: var(--muted);
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top">
            <div class="brand">
                <div class="logo">SS</div>
                <div>
                    <h1>SafeSpace — Alerts & Announcements</h1>
                    <div class="meta">Welcome back, <strong><?= htmlspecialchars($user_name) ?></strong> — <?= htmlspecialchars($user_faculty) ?></div>
                </div>
            </div>
            <div style="text-align:right">
                <div class="muted">Status: <strong>All Systems Normal</strong></div>
                <div style="margin-top:6px"><a class="link" href="profile.php">Profile & Settings</a></div>
            </div>
        </div>

        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="report_center.php">Report Center</a></li>
                <li><a href="map.php">Campus Map</a></li>
                <li><a href="announcement.php" class="active">Alerts & Announcements</a></li>
            </ul>
        </nav>

        <div class="page-title">
            <h2>Alerts & Announcements</h2>
            <p>Stay informed about campus safety notifications and updates</p>
        </div>

        <div class="tabs">
            <div class="tab active" data-category="all">All Alerts</div>
            <div class="tab" data-category="emergency">Emergency Alerts</div>
            <div class="tab" data-category="advisory">Safety Advisories</div>
            <div class="tab" data-category="info">Informational Announcements</div>
        </div>

        <div class="alert-cards">
            <?php if (empty($alerts)): ?>
                <div class="no-alerts">
                    <i class="fas fa-check-circle" style="font-size: 3rem; color: #0e7534; margin-bottom: 1rem;"></i>
                    <h3>No Active Alerts</h3>
                    <p>There are currently no active alerts or announcements. Check back later for updates.</p>
                </div>
            <?php else: ?>
                <?php foreach ($alerts as $alert): ?>
                    <?php
                    $category_class = '';
                    $icon = '';
                    
                    switch($alert['type']) {
                        case 'emergency':
                            $category_class = 'emergency';
                            $icon = 'fa-exclamation-circle';
                            break;
                        case 'advisory':
                            $category_class = 'advisory';
                            $icon = 'fa-exclamation-triangle';
                            break;
                        case 'info':
                            $category_class = 'info';
                            $icon = 'fa-info-circle';
                            break;
                    }
                    
                    $status_class = $alert['status'] == 'active' ? 'status-active' : 'status-resolved';
                    $status_text = $alert['status'] == 'active' ? 'ACTIVE' : 'RESOLVED';
                    ?>
                    
                    <div class="alert-card <?php echo $category_class; ?>" data-category="<?php echo $alert['type']; ?>">
                        <div class="alert-header">
                            <i class="fas <?php echo $icon; ?> alert-icon"></i>
                            <div class="alert-title"><?php echo htmlspecialchars($alert['title']); ?></div>
                        </div>
                        <div class="alert-body">
                            <div class="alert-meta">
                                <span class="alert-date"><?php echo htmlspecialchars($alert['date']); ?></span>
                                <span class="alert-status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                            </div>
                            <div class="alert-content">
                                <p><?php echo htmlspecialchars($alert['description']); ?></p>
                            </div>
                            <div class="alert-actions">
                                <button class="btn btn-primary">View Details</button>
                                <?php if ($alert['type'] == 'emergency'): ?>
                                    <button class="btn btn-secondary">View on Map</button>
                                <?php else: ?>
                                    <button class="btn btn-secondary">More Info</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="notification-settings">
            <h3>Notification Preferences</h3>
            <div class="setting-options">
                <div class="setting-option">
                    <label>
                        <input type="checkbox" checked>
                        Emergency Alerts
                    </label>
                </div>
                <div class="setting-option">
                    <label>
                        <input type="checkbox" checked>
                        Safety Advisories
                    </label>
                </div>
                <div class="setting-option">
                    <label>
                        <input type="checkbox" checked>
                        Informational Announcements
                    </label>
                </div>
                <div class="setting-option">
                    <label>
                        <input type="checkbox">
                        Email Notifications
                    </label>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const alertCards = document.querySelectorAll('.alert-card');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    tab.classList.add('active');
                    
                    const category = tab.getAttribute('data-category');
                    
                    // Show/hide alert cards based on category
                    alertCards.forEach(card => {
                        if (category === 'all') {
                            card.style.display = 'block';
                        } else {
                            if (card.getAttribute('data-category') === category) {
                                card.style.display = 'block';
                            } else {
                                card.style.display = 'none';
                            }
                        }
                    });
                });
            });
            
            // Add click effect to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
        });
    </script>
</body>
</html>