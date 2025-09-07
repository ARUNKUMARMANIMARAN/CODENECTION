<?php
// ------------------- DATABASE CONNECTION -------------------
$servername = "localhost"; 
$username   = "root";      // default for XAMPP/WAMP
$password   = "";          // default is empty
$dbname     = "hackathon";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ------------------- HANDLE FORM SUBMISSION -------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_report'])) {
    $name     = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $details  = $conn->real_escape_string($_POST['details']);

    $sql = "INSERT INTO reports (name, category, details, status, created_at) 
            VALUES ('$name', '$category', '$details', 'Pending', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Report submitted successfully!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// ------------------- HANDLE STATUS UPDATE -------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id     = intval($_POST['id']);
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "UPDATE reports SET status='$status' WHERE id=$id";
    $conn->query($sql);
}

// ------------------- FETCH REPORTS -------------------
$result = $conn->query("SELECT * FROM reports ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Center</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #fafafa; }
        h1, h2 { color: #333; }
        nav { background: #007BFF; padding: 12px; border-radius: 8px; margin-bottom: 25px; }
        nav a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        form { background: #fff; padding: 20px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        input, textarea, select, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
        button { background: #007BFF; color: white; font-weight: bold; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { border-collapse: collapse; width: 100%; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        table, th, td { border: none; padding: 12px; }
        th { background: #007BFF; color: white; text-align: left; }
        tr:nth-child(even) { background: #f9f9f9; }
        .status-pending { color: orange; font-weight: bold; }
        .status-resolved { color: green; font-weight: bold; }
    </style>
</head>
<body>

<!-- Navigation -->
<nav>
    <a href="home.php">🏠 Home</a>
    <a href="contact_page.php">📞 Emergency Contacts</a>
    <a href="report_center.php"><strong>📌 Report Center</strong></a>
</nav>

<h1>📌 Report Center (Hackathon Demo)</h1>

<!-- Report Form -->
<form method="POST">
    <h2>Submit a Report</h2>
    <label>Your Name:</label>
    <input type="text" name="name" required>

    <label>Category:</label>
    <select name="category" required>
        <option value="Safety">Safety</option>
        <option value="Lost & Found">Lost & Found</option>
        <option value="Harassment">Harassment</option>
        <option value="Other">Other</option>
    </select>

    <label>Details:</label>
    <textarea name="details" rows="4" required></textarea>

    <button type="submit" name="submit_report">Submit Report</button>
</form>

<!-- Reports Table -->
<h2>📋 All Reports</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Details</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Update</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= htmlspecialchars($row['details']) ?></td>
        <td class="<?= $row['status']=='Resolved' ? 'status-resolved' : 'status-pending' ?>">
            <?= $row['status'] ?>
        </td>
        <td><?= $row['created_at'] ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <select name="status">
                    <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                    <option value="Resolved" <?= $row['status']=='Resolved'?'selected':'' ?>>Resolved</option>
                </select>
                <button type="submit" name="update_status">✔</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
