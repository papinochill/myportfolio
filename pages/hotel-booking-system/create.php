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
$values = [
    'guest_name' => '',
    'room_number' => '',
    'check_in' => '',
    'check_out' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and trim every submitted field.
    foreach (array_keys($values) as $field) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    // Validate the case rules in PHP.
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

    // Save only when there are no errors.
    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO bookings (guest_name, room_number, check_in, check_out) VALUES (:guest_name, :room_number, :check_in, :check_out)');
        $stmt->execute([
            ':guest_name' => $values['guest_name'],
            ':room_number' => $values['room_number'],
            ':check_in' => $values['check_in'],
            ':check_out' => $values['check_out'],
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking - Hotel Booking Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Add Booking</h1>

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

    <form method="post" action="create.php">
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
            <button type="submit">Save</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
