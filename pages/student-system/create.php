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

$yearLevelOptions = ['1', '2', '3', '4'];

$errors = [];
$values = [
    'student_number' => '',
    'full_name' => '',
    'email' => '',
    'course' => '',
    'year_level' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and trim every submitted field.
    foreach (array_keys($values) as $field) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    // Validate the case rules in PHP.
    if ($values['student_number'] === '') {
        $errors[] = 'Student Number is required.';
    } elseif (textLength($values['student_number']) > 30) {
        $errors[] = 'Student Number must not exceed 30 characters.';
    }

    if ($values['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (textLength($values['full_name']) > 100) {
        $errors[] = 'Full Name must not exceed 100 characters.';
    }

    if ($values['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    } elseif (textLength($values['email']) > 100) {
        $errors[] = 'Email must not exceed 100 characters.';
    }

    if ($values['course'] === '') {
        $errors[] = 'Course is required.';
    } elseif (textLength($values['course']) > 100) {
        $errors[] = 'Course must not exceed 100 characters.';
    }

    if ($values['year_level'] === '') {
        $errors[] = 'Year Level is required.';
    } elseif (!in_array($values['year_level'], $yearLevelOptions, true)) {
        $errors[] = 'Year level must be 1, 2, 3, or 4.';
    }

    // Save only when there are no errors.
    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO students (student_number, full_name, email, course, year_level) VALUES (:student_number, :full_name, :email, :course, :year_level)');
        $stmt->execute([
            ':student_number' => $values['student_number'],
            ':full_name' => $values['full_name'],
            ':email' => $values['email'],
            ':course' => $values['course'],
            ':year_level' => (int) $values['year_level'],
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
    <title>Add Student - Student Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Add Student</h1>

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
            <label for="student_number">Student Number</label><br>
            <input type="text" id="student_number" name="student_number" maxlength="30" required value="<?php echo e($values['student_number']); ?>">
        </p>

        <p>
            <label for="full_name">Full Name</label><br>
            <input type="text" id="full_name" name="full_name" maxlength="100" required value="<?php echo e($values['full_name']); ?>">
        </p>

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" maxlength="100" required value="<?php echo e($values['email']); ?>">
        </p>

        <p>
            <label for="course">Course</label><br>
            <input type="text" id="course" name="course" maxlength="100" required value="<?php echo e($values['course']); ?>">
        </p>

        <p>
            <label for="year_level">Year Level</label><br>
            <select id="year_level" name="year_level" required>
                <option value="">-- Select year level --</option>
<?php foreach ($yearLevelOptions as $option): ?>
                <option value="<?php echo e($option); ?>"<?php echo $values['year_level'] === $option ? ' selected' : ''; ?>><?php echo e($option); ?></option>
<?php endforeach; ?>
            </select>
        </p>

        <p>
            <button type="submit">Save</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
