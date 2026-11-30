<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$records = $pdo->query('SELECT id, student_number, student_name, course_name, semester, status FROM enrollments ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Enrollment Information System</h1>

    <p><a href="create.php">Add New</a></p>

<?php if (count($records) === 0): ?>
    <p>No records found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Number</th>
                <th>Student Name</th>
                <th>Course Name</th>
                <th>Semester</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($records as $record): ?>
            <tr>
                <td><?php echo e($record['id']); ?></td>
                <td><?php echo e($record['student_number']); ?></td>
                <td><?php echo e($record['student_name']); ?></td>
                <td><?php echo e($record['course_name']); ?></td>
                <td><?php echo e($record['semester']); ?></td>
                <td><?php echo e($record['status']); ?></td>
                <td>
                    <a href="view.php?id=<?php echo (int) $record['id']; ?>">View</a> |
                    <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>
