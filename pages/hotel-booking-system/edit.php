<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function textLength($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function isValidDate($value)
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}


$errors = [];
$record = false;
$values = [
    'guest_name' => '',
    'room_number' => '',
    'check_in' => '',
    'check_out' => ''
];

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// The ID comes from the hidden input on POST and from the link on GET.
$rawId = $isPost ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, guest_name, room_number, check_in, check_out FROM bookings WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if ($record) {
    if ($isPost) {
        // Read and trim every submitted field.
        foreach (array_keys($values) as $field) {
            $input = $_POST[$field] ?? '';
            $values[$field] = is_string($input) ? trim($input) : '';
        }

        // Validate the same case rules used by create.php.
        if ($values['guest_name'] === '') {
            $errors[] = 'Guest Name is required.';
        } elseif (textLength($values['guest_name']) > 100) {
            $errors[] = 'Guest Name must not exceed 100 characters.';
        }

        if ($values['room_number'] === '') {
            $errors[] = 'Room Number is required.';
        } elseif (textLength($values['room_number']) > 20) {
            $errors[] = 'Room Number must not exceed 20 characters.';
        }

        if ($values['check_in'] === '') {
            $errors[] = 'Check-in Date is required.';
        } elseif (!isValidDate($values['check_in'])) {
            $errors[] = 'Check-in Date must be a valid date in YYYY-MM-DD format.';
        }

        if ($values['check_out'] === '') {
            $errors[] = 'Check-out Date is required.';
        } elseif (!isValidDate($values['check_out'])) {
            $errors[] = 'Check-out Date must be a valid date in YYYY-MM-DD format.';
        }

        if (
            $values['check_in'] !== '' && $values['check_out'] !== ''
            && isValidDate($values['check_in']) && isValidDate($values['check_out'])
            && $values['check_out'] <= $values['check_in']
        ) {
            $errors[] = 'Check-out date must be later than the check-in date.';
        }

        // Update only the selected row.
        if (count($errors) === 0) {
            $stmt = $pdo->prepare('UPDATE bookings SET guest_name = :guest_name, room_number = :room_number, check_in = :check_in, check_out = :check_out WHERE id = :id');
            $stmt->execute([
                ':guest_name' => $values['guest_name'],
                ':room_number' => $values['room_number'],
                ':check_in' => $values['check_in'],
                ':check_out' => $values['check_out'],
                ':id' => $id,
            ]);

            header('Location: index.php');
            exit;
        }
    } else {
        // GET: fill the form with the saved values.
        $values = [
            'guest_name' => (string) $record['guest_name'],
            'room_number' => (string) $record['room_number'],
            'check_in' => (string) $record['check_in'],
            'check_out' => (string) $record['check_out'],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - Hotel Booking Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Edit Booking</h1>

<?php if (!$record): ?>
    <p>Record not found.</p>
<?php else: ?>
<?php if (count($errors) > 0): ?>
    <div>
        <strong>Please fix the following:</strong>
        <ul>
<?php foreach ($errors as $error): ?>
            <li><?php echo e($error); ?></li>
<?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

    <p>Record ID: <?php echo e($record['id']); ?></p>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?php echo e($record['id']); ?>">

        <p>
            <label for="guest_name">Guest Name</label><br>
            <input type="text" id="guest_name" name="guest_name" maxlength="100" required value="<?php echo e($values['guest_name']); ?>">
        </p>

        <p>
            <label for="room_number">Room Number</label><br>
            <input type="text" id="room_number" name="room_number" maxlength="20" required value="<?php echo e($values['room_number']); ?>">
        </p>

        <p>
            <label for="check_in">Check-in Date</label><br>
            <input type="date" id="check_in" name="check_in" required value="<?php echo e($values['check_in']); ?>">
        </p>

        <p>
            <label for="check_out">Check-out Date</label><br>
            <input type="date" id="check_out" name="check_out" required value="<?php echo e($values['check_out']); ?>">
        </p>

        <p>
            <button type="submit">Update</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>
<?php endif; ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
