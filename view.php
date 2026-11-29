<?php
require 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid ID. <a href="index.php">Back</a>'); }
$s = $pdo->prepare("SELECT * FROM permits WHERE id = ?");
$s->execute([$id]); $r = $s->fetch();
if (!$r) { http_response_code(404); exit('Record not found. <a href="index.php">Back</a>'); }
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Parking Permit Information System</title></head><body>
<h1>Parking Permit Information System Details</h1><p><strong>ID:</strong> <?= e($r['id']) ?></p><p><strong>Owner Name:</strong> <?= e($r['owner_name']) ?></p><p><strong>Vehicle Plate:</strong> <?= e($r['vehicle_plate']) ?></p><p><strong>Valid From:</strong> <?= e($r['valid_from']) ?></p><p><strong>Valid Until:</strong> <?= e($r['valid_until']) ?></p>
<p><a href="index.php">Back</a></p></body></html>
