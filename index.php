<?php
require 'config.php';
$rows = $pdo->query("SELECT id, owner_name, vehicle_plate, valid_from, valid_until FROM permits ORDER BY id")->fetchAll();
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Parking Permit Information System</title></head><body>
<h1>Parking Permit Information System</h1><p><a href="create.php">Add New</a></p>
<?php if ($rows): ?><table border="1" cellpadding="8">
<tr><th>ID</th><th>Owner Name</th><th>Vehicle Plate</th><th>Valid From</th><th>Valid Until</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['id']) ?></td><td><?= e($r['owner_name']) ?></td><td><?= e($r['vehicle_plate']) ?></td><td><?= e($r['valid_from']) ?></td><td><?= e($r['valid_until']) ?></td>
<td><a href="view.php?id=<?= e($r['id']) ?>">View</a> |
<a href="edit.php?id=<?= e($r['id']) ?>">Edit</a> |
<a href="delete.php?id=<?= e($r['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table><?php else: ?><p>No records found.</p><?php endif; ?>
</body></html>
