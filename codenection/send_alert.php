<?php
// send_alert.php
header('Content-Type: application/json; charset=utf-8');
$body = file_get_contents('php://input');
if (!$body) {
    echo json_encode(['success'=>false,'message'=>'No payload']);
    exit;
}
$data = json_decode($body, true);
if (!$data) {
    echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
    exit;
}
$lat = $data['lat'] ?? null;
$lon = $data['lon'] ?? null;
$silent = $data['silent'] ?? 0;
$note = $data['note'] ?? '';

$log = [
    'time' => date('c'),
    'lat' => $lat,
    'lon' => $lon,
    'silent' => $silent,
    'note' => $note
];
file_put_contents('alerts.log', json_encode($log).PHP_EOL, FILE_APPEND | LOCK_EX);

// In prototype: simulate notifying campus security by creating a file
file_put_contents('last_sos.json', json_encode($log, JSON_PRETTY_PRINT));

echo json_encode(['success'=>true,'sent'=>true]);