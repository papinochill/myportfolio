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
$record = false;
$values = [
    'student_number' => '',
    'student_name' => '',
    'course_name' => '',
    'semester' => '',
    'status' => ''
];

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// The ID comes from the hidden input on POST and from the link on GET.
$rawId = $isPost ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, student_number, student_name, course_name, semester, status FROM enrollments WHERE id = :id');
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

        // Update only the selected row.
        if (count($errors) === 0) {
            $stmt = $pdo->prepare('UPDATE enrollments SET student_number = :student_number, student_name = :student_name, course_name = :course_name, semester = :semester, status = :status WHERE id = :id');
            $stmt->execute([
                ':student_number' => $values['student_number'],
                ':student_name' => $values['student_name'],
                ':course_name' => $values['course_name'],
                ':semester' => $values['semester'],
                ':status' => $values['status'],
                ':id' => $id,
            ]);

            header('Location: index.php');
            exit;
        }
    } else {
        // GET: fill the form with the saved values.
        $values = [
            'student_number' => (string) $record['student_number'],
            'student_name' => (string) $record['student_name'],
            'course_name' => (string) $record['course_name'],
            'semester' => (string) $record['semester'],
            'status' => (string) $record['status'],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Enrollment - Enrollment Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Edit Enrollment</h1>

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
            <button type="submit">Update</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>
<?php endif; ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
