<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$record = false;
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, guest_name, room_number, check_in, check_out FROM bookings WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking - Hotel Booking Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>View Booking</h1>

<?php if (!$record): ?>
    <p>Record not found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">ID</th><td><?php echo e($record['id']); ?></td></tr>
        <tr><th align="left">Guest Name</th><td><?php echo e($record['guest_name']); ?></td></tr>
        <tr><th align="left">Room Number</th><td><?php echo e($record['room_number']); ?></td></tr>
        <tr><th align="left">Check-in Date</th><td><?php echo e($record['check_in']); ?></td></tr>
        <tr><th align="left">Check-out Date</th><td><?php echo e($record['check_out']); ?></td></tr>
    </table>

    <p>
        <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
    </p>
<?php endif; ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
