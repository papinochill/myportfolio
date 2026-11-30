<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$records = $pdo->query('SELECT id, title, author, category, copies FROM books ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <h1 class="title">LIBRARY INFORMATION SYSTEM</h1>
    <p><a href="create.php">Add New</a></p>


    <?php if (count($records) === 0): ?>
        <p>No records found.</p>
    <?php else: ?>
        <div class="container">
            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Copies</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?php echo e($record['id']); ?></td>
                            <td><?php echo e($record['title']); ?></td>
                            <td><?php echo e($record['author']); ?></td>
                            <td><?php echo e($record['category']); ?></td>
                            <td><?php echo e($record['copies']); ?></td>
                            <td>
                                <a href="view.php?id=<?php echo (int) $record['id']; ?>">View</a> |
                                <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
                                <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>


</body>

</html>