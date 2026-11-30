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
    'product_name' => '',
    'category' => '',
    'price' => '',
    'stock' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and trim every submitted field.
    foreach (array_keys($values) as $field) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    // Validate the case rules in PHP.
    if ($values['product_name'] === '') {
        $errors[] = 'Product Name is required.';
    } elseif (textLength($values['product_name']) > 100) {
        $errors[] = 'Product Name must not exceed 100 characters.';
    }

    if ($values['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (textLength($values['category']) > 50) {
        $errors[] = 'Category must not exceed 50 characters.';
    }

    if ($values['price'] === '') {
        $errors[] = 'Price is required.';
    } elseif (!preg_match('/^([0-9]{1,8}(\.[0-9]{1,2})?|\.[0-9]{1,2})$/', $values['price'])) {
        $errors[] = 'Price must be a number of 0 or more with at most two decimal places (for example 45.50).';
    }

    if ($values['stock'] === '') {
        $errors[] = 'Stock is required.';
    } elseif (!preg_match('/^[0-9]{1,9}$/', $values['stock'])) {
        $errors[] = 'Stock must be a whole number from 0 to 999999999 (zero is allowed).';
    }

    // Save only when there are no errors.
    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO products (product_name, category, price, stock) VALUES (:product_name, :category, :price, :stock)');
        $stmt->execute([
            ':product_name' => $values['product_name'],
            ':category' => $values['category'],
            ':price' => number_format((float) $values['price'], 2, '.', ''),
            ':stock' => (int) $values['stock'],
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
    <title>Add Product - Product Information System</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Add Product</h1>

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
            <label for="product_name">Product Name</label><br>
            <input type="text" id="product_name" name="product_name" maxlength="100" required value="<?php echo e($values['product_name']); ?>">
        </p>

        <p>
            <label for="category">Category</label><br>
            <input type="text" id="category" name="category" maxlength="50" required value="<?php echo e($values['category']); ?>">
        </p>

        <p>
            <label for="price">Price</label><br>
            <input type="number" id="price" name="price" min="0" step="0.01" required value="<?php echo e($values['price']); ?>">
        </p>

        <p>
            <label for="stock">Stock</label><br>
            <input type="number" id="stock" name="stock" min="0" step="1" required value="<?php echo e($values['stock']); ?>">
        </p>

        <p>
            <button type="submit">Save</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
