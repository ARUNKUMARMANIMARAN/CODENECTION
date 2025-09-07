<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// If no user session exists, create a demo user
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = ['name' => 'Arun Kumar', 'role' => 'Student', 'faculty' => 'FSKTM'];
}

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
    <title>SafeSpace — Campus Map</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
        
        .map-container {
            height: 500px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(18,38,63,0.06);
            margin-bottom: 20px;
            position: relative;
        }
        
        #map {
            height: 100%;
            width: 100%;
        }
        
        .map-controls {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: var(--card);
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(18,38,63,0.1);
        }
        
        .map-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--card);
            border: 1px solid #e5e7eb;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--accent);
        }
        
        .map-btn:hover {
            background: #e6eefd;
            transform: scale(1.05);
        }
        
        .location-info {
            position: absolute;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
            background: var(--card);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(18,38,63,0.1);
            max-width: 300px;
        }
        
        .location-info h3 {
            margin-bottom: 10px;
            color: var(--accent);
        }
        
        .location-info p {
            margin-bottom: 5px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .legend {
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background: var(--card);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(18,38,63,0.1);
        }
        
        .legend h3 {
            margin-bottom: 10px;
            color: var(--accent);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .emergency-color {
            background-color: var(--danger);
        }
        
        .safe-route-color {
            background-color: #40c057;
        }
        
        .building-color {
            background-color: var(--accent);
        }
        
        .location-marker {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--accent);
            border: 3px solid white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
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
        
        .map-sidebar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }
        
        .map-feature {
            background: var(--card);
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 6px 20px rgba(18,38,63,0.06);
        }
        
        .map-feature h3 {
            margin-bottom: 12px;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            cursor: pointer;
        }
        
        .feature-item input[type="checkbox"] {
            margin-right: 10px;
            width: 18px;
            height: 18px;
        }
        
        .feature-item label {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
        }
        
        .feature-item i {
            font-size: 18px;
            width: 24px;
        }
        
        .emergency-contacts {
            background: #fff4f4;
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }
        
        .emergency-contacts h3 {
            color: var(--danger);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .contact-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #ffe0e0;
        }
        
        .contact-item:last-child {
            border-bottom: none;
        }
        
        .contact-name {
            font-weight: 500;
        }
        
        .contact-number {
            color: var(--danger);
            font-weight: 600;
        }
        
        @media (max-width: 880px) {
            .map-sidebar {
                grid-template-columns: 1fr;
            }
            
            .logo {
                width: 48px;
                height: 48px;
            }
            
            .map-container {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top">
            <div class="brand">
                <div class="logo">SS</div>
                <div>
                    <h1>SafeSpace — Campus Map</h1>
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
                <li><a href="report.php">Report Center</a></li>
                <li><a href="report_center.php" class="active">Campus Map</a></li>
                <li><a href="announcement.php">Alerts & Announcements</a></li>
            </ul>
        </nav>

        <div class="page-title">
            <h2>UTHM Campus Map</h2>
            <p>Explore campus facilities, safe routes, and emergency resources</p>
        </div>

        <div class="map-sidebar">
            <div class="map-feature">
                <h3><i class="fas fa-layer-group"></i> Map Layers</h3>
                <div class="feature-item">
                    <input type="checkbox" id="emergencyPhones" checked>
                    <label for="emergencyPhones">
                        <i class="fas fa-phone-alt" style="color: var(--danger);"></i>
                        Emergency Phones
                    </label>
                </div>
                <div class="feature-item">
                    <input type="checkbox" id="safeRoutes" checked>
                    <label for="safeRoutes">
                        <i class="fas fa-walking" style="color: #40c057;"></i>
                        Safe Routes
                    </label>
                </div>
                <div class="feature-item">
                    <input type="checkbox" id="buildings" checked>
                    <label for="buildings">
                        <i class="fas fa-building" style="color: var(--accent);"></i>
                        Building Info
                    </label>
                </div>
            </div>
            
            <div class="map-feature">
                <h3><i class="fas fa-user-shield"></i> My Safety</h3>
                <div class="feature-item">
                    <input type="checkbox" id="shareLocation">
                    <label for="shareLocation">
                        <i class="fas fa-location-dot" style="color: var(--accent);"></i>
                        Share My Location
                    </label>
                </div>
                <div class="feature-item">
                    <input type="checkbox" id="notifications" checked>
                    <label for="notifications">
                        <i class="fas fa-bell" style="color: #ff9b27;"></i>
                        Enable Notifications
                    </label>
                </div>
                <div class="feature-item">
                    <input type="checkbox" id="nightMode">
                    <label for="nightMode">
                        <i class="fas fa-moon" style="color: #6b7280;"></i>
                        Night Mode
                    </label>
                </div>
            </div>
        </div>

        <div class="map-container">
            <div id="map"></div>
            
            <div class="map-controls">
                <div class="map-btn" id="locate-me">
                    <i class="fas fa-location-dot"></i>
                </div>
                <div class="map-btn" id="zoom-in">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="map-btn" id="zoom-out">
                    <i class="fas fa-minus"></i>
                </div>
                <div class="map-btn" id="fullscreen">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            
            <div class="location-info">
                <h3>UTHM Main Campus</h3>
                <p><i class="fas fa-map-marker-alt"></i> Parit Raja, Batu Pahat, Johor</p>
                <p><i class="fas fa-phone"></i> +60 7-453 7000</p>
            </div>
            
            <div class="legend">
                <h3>Map Legend</h3>
                <div class="legend-item">
                    <div class="legend-color emergency-color"></div>
                    <span>Emergency Phones</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color safe-route-color"></div>
                    <span>Safe Routes</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color building-color"></div>
                    <span>Buildings</span>
                </div>
            </div>
        </div>

        <div class="emergency-contacts">
            <h3><i class="fas fa-exclamation-circle"></i> Emergency Contacts</h3>
            <div class="contact-item">
                <span class="contact-name">Campus Security</span>
                <span class="contact-number">(07) 123-4567</span>
            </div>
            <div class="contact-item">
                <span class="contact-name">Emergency Line</span>
                <span class="contact-number">999</span>
            </div>
            <div class="contact-item">
                <span class="contact-name">Health Center</span>
                <span class="contact-number">(07) 765-4321</span>
            </div>
            <div class="contact-item">
                <span class="contact-name">Campus Escort</span>
                <span class="contact-number">(07) 555-1212</span>
            </div>
        </div>
    </div>

    <script>
        // Initialize map with UTHM coordinates
        // UTHM Main Campus location: 1.8656° N, 103.1159° E
        const map = L.map('map').setView([1.8656, 103.1159], 16);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Add UTHM main marker
        const uthmMarker = L.marker([1.8656, 103.1159], {
            icon: L.divIcon({
                html: '<i class="fas fa-school" style="color: #0b6cf6; font-size: 20px;"></i>',
                className: 'location-marker',
                iconSize: [24, 24]
            })
        }).addTo(map).bindPopup("<strong>Universiti Tun Hussein Onn Malaysia (UTHM)</strong><br>Main Campus<br>Parit Raja, Batu Pahat, Johor");
        
        // Add faculty buildings
        const faculties = [
            {lat: 1.8660, lng: 103.1165, name: "Faculty of Electrical and Electronic Engineering", code: "FKEE"},
            {lat: 1.8648, lng: 103.1162, name: "Faculty of Mechanical and Manufacturing Engineering", code: "FKMP"},
            {lat: 1.8652, lng: 103.1152, name: "Faculty of Civil Engineering and Built Environment", code: "FKASA"},
            {lat: 1.8640, lng: 103.1158, name: "Faculty of Computer Science and Information Technology", code: "FSKTM"},
            {lat: 1.8665, lng: 103.1148, name: "Faculty of Technology Management and Business", code: "FPTP"},
            {lat: 1.8635, lng: 103.1170, name: "Faculty of Technical and Vocational Education", code: "FPTV"}
        ];
        
        faculties.forEach(faculty => {
            L.marker([faculty.lat, faculty.lng], {
                icon: L.divIcon({
                    html: '<i class="fas fa-building" style="color: #0b6cf6; font-size: 20px;"></i>',
                    className: 'location-marker',
                    iconSize: [24, 24]
                })
            }).addTo(map).bindPopup(`<strong>${faculty.name}</strong><br>(${faculty.code})`);
        });
        
        // Add important locations
        const importantLocations = [
            {lat: 1.8668, lng: 103.1155, name: "Main Library", icon: "book", color: "#1c71d8"},
            {lat: 1.8645, lng: 103.1145, name: "Student Center", icon: "users", color: "#40c057"},
            {lat: 1.8658, lng: 103.1170, name: "Cafeteria", icon: "utensils", color: "#ff9b27"},
            {lat: 1.8638, lng: 103.1165, name: "Sports Complex", icon: "running", color: "#e01b24"},
            {lat: 1.8670, lng: 103.1160, name: "Health Center", icon: "first-aid", color: "#e01b24"}
        ];
        
        importantLocations.forEach(location => {
            L.marker([location.lat, location.lng], {
                icon: L.divIcon({
                    html: `<i class="fas fa-${location.icon}" style="color: ${location.color}; font-size: 20px;"></i>`,
                    className: 'location-marker',
                    iconSize: [24, 24]
                })
            }).addTo(map).bindPopup(`<strong>${location.name}</strong>`);
        });
        
        // Add emergency phones
        const emergencyPhones = [
            {lat: 1.8662, lng: 103.1168, name: "Emergency Phone #1 (Near FKEE)"},
            {lat: 1.8642, lng: 103.1155, name: "Emergency Phone #2 (Near FSKTM)"},
            {lat: 1.8650, lng: 103.1172, name: "Emergency Phone #3 (Sports Complex)"},
            {lat: 1.8672, lng: 103.1152, name: "Emergency Phone #4 (Library)"},
            {lat: 1.8632, lng: 103.1148, name: "Emergency Phone #5 (South Entrance)"}
        ];
        
        emergencyPhones.forEach(phone => {
            L.marker([phone.lat, phone.lng], {
                icon: L.divIcon({
                    html: '<i class="fas fa-phone-alt" style="color: #f44336; font-size: 20px;"></i>',
                    className: 'location-marker',
                    iconSize: [24, 24]
                })
            }).addTo(map).bindPopup(`<strong>${phone.name}</strong><br><span style="color: #e01b24; font-weight: bold;">Emergency Line: 999</span>`);
        });
        
        // Add safe routes
        const safeRoutes = [
            {points: [[1.8632, 103.1148], [1.8640, 103.1150], [1.8650, 103.1152], [1.8660, 103.1155]], name: "South to Main Campus Route"},
            {points: [[1.8672, 103.1152], [1.8665, 103.1153], [1.8655, 103.1154], [1.8645, 103.1155]], name: "Library to FSKTM Route"}
        ];
        
        safeRoutes.forEach(route => {
            L.polyline(route.points, {color: '#40c057', weight: 5}).addTo(map).bindPopup(`<strong>${route.name}</strong><br>Well-lit path with security patrol`);
        });
        
        // Add user location marker
        let userLocation = null;
        let userMarker = null;
        
        // Locate me functionality
        document.getElementById('locate-me').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        // Remove existing user marker if any
                        if (userMarker) {
                            map.removeLayer(userMarker);
                        }
                        
                        // Add new user marker
                        userMarker = L.marker([lat, lng], {
                            icon: L.divIcon({
                                html: '<i class="fas fa-user" style="color: #0b6cf6; font-size: 20px;"></i>',
                                className: 'location-marker',
                                iconSize: [24, 24]
                            })
                        }).addTo(map).bindPopup("Your location");
                        
                        // Pan map to user location
                        map.setView([lat, lng], 18);
                        
                        // Update location info
                        document.querySelector('.location-info').innerHTML = `
                            <h3>Your Location</h3>
                            <p><i class="fas fa-location-dot"></i> Latitude: ${lat.toFixed(6)}</p>
                            <p><i class="fas fa-location-dot"></i> Longitude: ${lng.toFixed(6)}</p>
                            <p><i class="fas fa-clock"></i> Located at: ${new Date().toLocaleTimeString()}</p>
                        `;
                    },
                    function(error) {
                        alert("Unable to retrieve your location. Please check your browser settings.");
                    }
                );
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        });
        
        // Zoom in functionality
        document.getElementById('zoom-in').addEventListener('click', function() {
            map.zoomIn();
        });
        
        // Zoom out functionality
        document.getElementById('zoom-out').addEventListener('click', function() {
            map.zoomOut();
        });
        
        // Fullscreen functionality
        document.getElementById('fullscreen').addEventListener('click', function() {
            const elem = document.getElementById('map');
            if (!document.fullscreenElement) {
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.webkitRequestFullscreen) {
                    elem.webkitRequestFullscreen();
                } else if (elem.msRequestFullscreen) {
                    elem.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        });
        
        // Update location info when clicking on markers
        // map.on('popupopen', function(e) {
        //     const popup = e.popup;
        //     const content = popup.getContent();
        //     document.querySelector('.location-info').innerHTML = `
        //         <h3>${typeof content === 'string' ? content.replace(/<[^>]*>/g, '') : 'Location Details'}</h3>
        //         <p><i class="fas fa-map-marker-alt"></i> ${e.latlng.lat.toFixed(6)}, ${e.latlng.lng.toFixed(6)}</p>
        //     `;
        // });

        map.on('popupopen', function(e) {
        const popup = e.popup;
        const content = popup.getContent();
        const source = popup._source; // the marker or layer

        let coordsText = "Coordinates not available";
        if (source && source.getLatLng) {
            const coords = source.getLatLng();
            coordsText = `${coords.lat.toFixed(6)}, ${coords.lng.toFixed(6)}`;
        }

        document.querySelector('.location-info').innerHTML = `
            <h3>${typeof content === 'string' ? content.replace(/<[^>]*>/g, '') : 'Location Details'}</h3>
            <p><i class="fas fa-map-marker-alt"></i> ${coordsText}</p>
        `;
    });

    </script>
</body>
</html>