<?php
require 'config.php';
$id = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT)
    : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid ID. <a href="index.php">Back</a>'); }
$s = $pdo->prepare("SELECT * FROM permits WHERE id = ?");
$s->execute([$id]); $r = $s->fetch();
if (!$r) { http_response_code(404); exit('Record not found. <a href="index.php">Back</a>'); }
$owner_name = '';
$vehicle_plate = '';
$valid_from = '';
$valid_until = '';
$owner_name = $r['owner_name'];
$vehicle_plate = $r['vehicle_plate'];
$valid_from = $r['valid_from'];
$valid_until = $r['valid_until'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $owner_name = trim($_POST['owner_name'] ?? '');
    $vehicle_plate = trim($_POST['vehicle_plate'] ?? '');
    $valid_from = trim($_POST['valid_from'] ?? '');
    $valid_until = trim($_POST['valid_until'] ?? '');
    if ($owner_name === '' || strlen($owner_name) > 100) $errors[] = 'Owner name is required (maximum 100 characters).';
    if ($vehicle_plate === '' || strlen($vehicle_plate) > 20) $errors[] = 'Vehicle plate is required (maximum 20 characters).';
    $start = DateTime::createFromFormat('!Y-m-d', $valid_from);
    $se = DateTime::getLastErrors();
    $startOK = $start && $start->format('Y-m-d') === $valid_from && ($se === false || ($se['warning_count'] === 0 && $se['error_count'] === 0));
    $end = DateTime::createFromFormat('!Y-m-d', $valid_until);
    $ee = DateTime::getLastErrors();
    $endOK = $end && $end->format('Y-m-d') === $valid_until && ($ee === false || ($ee['warning_count'] === 0 && $ee['error_count'] === 0));
    if (!$startOK) $errors[] = 'Enter a real start date in YYYY-MM-DD format.';
    if (!$endOK) $errors[] = 'Enter a real end date in YYYY-MM-DD format.';
    if ($startOK && $endOK && $valid_until <= $valid_from) $errors[] = 'Validity end date must be later than the start date.';

    if (!$errors) {
        $s = $pdo->prepare("UPDATE permits SET " . implode(", ", array_map(fn($c) => "$c = ?", explode(", ", "owner_name, vehicle_plate, valid_from, valid_until"))) . " WHERE id = ?");
        $s->execute([$owner_name, $vehicle_plate, $valid_from, $valid_until, $id]);
        header('Location: view.php?id=' . $id); exit;
    }
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Edit Parking Permit Information System</title></head><body>
<h1>Edit Parking Permit Information System (ID: <?= e($id) ?>)</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" action="edit.php"><input type="hidden" name="id" value="<?= e($id) ?>"><p><label>Owner Name: <input type="text" name="owner_name" required maxlength="100" value="<?= e($owner_name) ?>"></label></p>
<p><label>Vehicle Plate: <input type="text" name="vehicle_plate" required maxlength="20" value="<?= e($vehicle_plate) ?>"></label></p>
<p><label>Valid From: <input type="date" name="valid_from" required value="<?= e($valid_from) ?>"></label></p>
<p><label>Valid Until: <input type="date" name="valid_until" required value="<?= e($valid_until) ?>"></label></p>
<button type="submit">Update</button></form>
<p><a href="view.php?id=<?= e($id) ?>">Cancel</a></p></body></html>
