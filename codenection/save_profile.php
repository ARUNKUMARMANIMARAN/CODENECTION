<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

$profileFile = 'profiles.json';

// Load existing data
$all = [];
if (file_exists($profileFile)) {
    $json = file_get_contents($profileFile);
    $all = json_decode($json,true);
    if (!is_array($all)) $all = [];
}

// Collect submitted data
$data = [
    'fullname' => $_POST['fullname'] ?? '',
    'role' => $_POST['role'] ?? '',
    'faculty' => $_POST['faculty'] ?? '',
    'em1' => $_POST['em1'] ?? '',
    'em2' => $_POST['em2'] ?? '',
    'access' => $_POST['access'] ?? '',
    'silent_sos' => !empty($_POST['silent_sos']),
    'avatar' => ''
];

// Handle avatar upload if provided
if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
    $filename = 'uploads/'.uniqid('avatar_').'.'.$ext;
    if (!is_dir('uploads')) mkdir('uploads');
    move_uploaded_file($_FILES['avatar']['tmp_name'], $filename);
    $data['avatar'] = $filename;
} else {
    // keep existing avatar if any
    if (isset($all[$_SESSION['user']['name']]['avatar'])) {
        $data['avatar'] = $all[$_SESSION['user']['name']]['avatar'];
    }
}

// Save
$all[$_SESSION['user']['name']] = $data;
file_put_contents($profileFile, json_encode($all, JSON_PRETTY_PRINT));

// Redirect back with flag
header("Location: profile.php?saved=1");
exit;