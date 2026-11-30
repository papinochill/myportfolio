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

$statusOptions = ['Enrolled', 'Dropped'];

$errors = [];
$values = [
    'student_number' => '',
    'student_name' => '',
    'course_name' => '',
    'semester' => '',
    'status' => ''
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

    if ($values['student_name'] === '') {
        $errors[] = 'Student Name is required.';
    } elseif (textLength($values['student_name']) > 100) {
        $errors[] = 'Student Name must not exceed 100 characters.';
    }

    if ($values['course_name'] === '') {
        $errors[] = 'Course Name is required.';
    } elseif (textLength($values['course_name']) > 100) {
        $errors[] = 'Course Name must not exceed 100 characters.';
    }

    if ($values['semester'] === '') {
        $errors[] = 'Semester is required.';
    } elseif (textLength($values['semester']) > 50) {
        $errors[] = 'Semester must not exceed 50 characters.';
    }

    if ($values['status'] === '') {
        $errors[] = 'Status is required.';
    } elseif (!in_array($values['status'], $statusOptions, true)) {
        $errors[] = 'Status must be either Enrolled or Dropped.';
    }

    // Save only when there are no errors.
    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO enrollments (student_number, student_name, course_name, semester, status) VALUES (:student_number, :student_name, :course_name, :semester, :status)');
        $stmt->execute([
            ':student_number' => $values['student_number'],
            ':student_name' => $values['student_name'],
            ':course_name' => $values['course_name'],
            ':semester' => $values['semester'],
            ':status' => $values['status'],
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
    <title>Add Enrollment - Enrollment Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Add Enrollment</h1>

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
            <label for="student_name">Student Name</label><br>
            <input type="text" id="student_name" name="student_name" maxlength="100" required value="<?php echo e($values['student_name']); ?>">
        </p>

        <p>
            <label for="course_name">Course Name</label><br>
            <input type="text" id="course_name" name="course_name" maxlength="100" required value="<?php echo e($values['course_name']); ?>">
        </p>

        <p>
            <label for="semester">Semester</label><br>
            <input type="text" id="semester" name="semester" maxlength="50" required value="<?php echo e($values['semester']); ?>">
        </p>

        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <option value="">-- Select status --</option>
<?php foreach ($statusOptions as $option): ?>
                <option value="<?php echo e($option); ?>"<?php echo $values['status'] === $option ? ' selected' : ''; ?>><?php echo e($option); ?></option>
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
