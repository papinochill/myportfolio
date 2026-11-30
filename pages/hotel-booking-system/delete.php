<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$record = false;
$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// The ID comes from the hidden input on POST and from the link on GET.
$rawId = $isPost ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, guest_name, room_number, check_in, check_out FROM bookings WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

// Delete only after a POST confirmation for a record that exists.
if ($record && $isPost) {
    $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = :id');
    $stmt->execute([':id' => $id]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Booking - Hotel Booking Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Delete Booking</h1>

<?php if (!$record): ?>
    <p>Record not found.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <p>Are you sure you want to delete this booking? This cannot be undone.</p>

    <p><strong>ID:</strong> <?php echo e($record['id']); ?></p>
    <p><strong>Guest Name:</strong> <?php echo e($record['guest_name']); ?></p>
    <p><strong>Room Number:</strong> <?php echo e($record['room_number']); ?></p>
    <p><strong>Check-in Date:</strong> <?php echo e($record['check_in']); ?></p>
    <p><strong>Check-out Date:</strong> <?php echo e($record['check_out']); ?></p>

    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?php echo e($record['id']); ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>
</body>
</html>
