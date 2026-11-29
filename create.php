<?php
require 'config.php';
$owner_name = '';
$vehicle_plate = '';
$valid_from = '';
$valid_until = '';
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
        $s = $pdo->prepare("INSERT INTO permits (owner_name, vehicle_plate, valid_from, valid_until) VALUES (?, ?, ?, ?)");
        $s->execute([$owner_name, $vehicle_plate, $valid_from, $valid_until]);
        header('Location: index.php'); exit;
    }
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Add Parking Permit Information System</title></head><body>
<h1>Add Parking Permit Information System</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" action="create.php"><p><label>Owner Name: <input type="text" name="owner_name" required maxlength="100" value="<?= e($owner_name) ?>"></label></p>
<p><label>Vehicle Plate: <input type="text" name="vehicle_plate" required maxlength="20" value="<?= e($vehicle_plate) ?>"></label></p>
<p><label>Valid From: <input type="date" name="valid_from" required value="<?= e($valid_from) ?>"></label></p>
<p><label>Valid Until: <input type="date" name="valid_until" required value="<?= e($valid_until) ?>"></label></p>
<button type="submit">Save</button></form>
<p><a href="index.php">Cancel / Back</a></p></body></html>
