<?php
// request_training.php
header('Content-Type: application/json; charset=utf-8');
$body = file_get_contents('php://input');
$data = json_decode($body, true);
if (!$data || !isset($data['topic'])) {
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit;
}
$req = [
  'time'=>date('c'),
  'topic'=>substr($data['topic'],0,200),
  'user'=> $data['user'] ?? 'anonymous'
];
file_put_contents('training_requests.log', json_encode($req).PHP_EOL, FILE_APPEND|LOCK_EX);
echo json_encode(['success'=>true]);