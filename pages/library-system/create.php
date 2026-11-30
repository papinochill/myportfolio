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


$errors = [];
$values = [
    'title' => '',
    'author' => '',
    'category' => '',
    'copies' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and trim every submitted field.
    foreach (array_keys($values) as $field) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    // Validate the case rules in PHP.
    if ($values['title'] === '') {
        $errors[] = 'Title is required.';
    } elseif (textLength($values['title']) > 150) {
        $errors[] = 'Title must not exceed 150 characters.';
    }

    if ($values['author'] === '') {
        $errors[] = 'Author is required.';
    } elseif (textLength($values['author']) > 100) {
        $errors[] = 'Author must not exceed 100 characters.';
    }

    if ($values['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (textLength($values['category']) > 50) {
        $errors[] = 'Category must not exceed 50 characters.';
    }

    if ($values['copies'] === '') {
        $errors[] = 'Copies is required.';
    } elseif (!preg_match('/^[0-9]{1,9}$/', $values['copies'])) {
        $errors[] = 'Copies must be a whole number from 0 to 999999999 (zero is allowed).';
    }

    // Save only when there are no errors.
    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, category, copies) VALUES (:title, :author, :category, :copies)');
        $stmt->execute([
            ':title' => $values['title'],
            ':author' => $values['author'],
            ':category' => $values['category'],
            ':copies' => (int) $values['copies'],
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
    <title>Add Book - Library Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Add Book</h1>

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
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" maxlength="150" required value="<?php echo e($values['title']); ?>">
        </p>

        <p>
            <label for="author">Author</label><br>
            <input type="text" id="author" name="author" maxlength="100" required value="<?php echo e($values['author']); ?>">
        </p>

        <p>
            <label for="category">Category</label><br>
            <input type="text" id="category" name="category" maxlength="50" required value="<?php echo e($values['category']); ?>">
        </p>

        <p>
            <label for="copies">Copies</label><br>
            <input type="number" id="copies" name="copies" min="0" step="1" required value="<?php echo e($values['copies']); ?>">
        </p>

        <p>
            <button type="submit">Save</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
