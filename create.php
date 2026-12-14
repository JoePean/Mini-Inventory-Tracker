<?php
require_once __DIR__ . '/config/database.php';

$statuses = ['In Stock', 'Low Stock', 'Out of Stock'];
$errors = [];
$name = '';
$category = '';
$quantity = '0';
$status = 'In Stock';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantityInput = $_POST['quantity'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($name === '') {
        $errors[] = 'Item name is required.';
    }
    if ($category === '') {
        $errors[] = 'Category is required.';
    }

    $validatedQuantity = filter_var($quantityInput, FILTER_VALIDATE_INT);
    if ($validatedQuantity === false || $validatedQuantity < 0) {
        $errors[] = 'Quantity must be a whole number that is zero or greater.';
    } else {
        $quantity = (string) $validatedQuantity;
    }

    if (!in_array($status, $statuses, true)) {
        $errors[] = 'Please select a valid status.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO items (name, category, quantity, status)
             VALUES (:name, :category, :quantity, :status)"
        );
        $stmt->execute([
            'name' => $name,
            'category' => $category,
            'quantity' => $validatedQuantity,
            'status' => $status
        ]);

        header('Location: index.php?message=created');
        exit;
    }
}

$pageTitle = 'Add Item';
require_once __DIR__ . '/includes/header.php';
?>
<div class="mb-3">
    <h1 class="h3 mb-1">Add Inventory Item</h1>
    <p class="text-muted mb-0">Enter the details for the new item.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="create.php">
            <div class="mb-3">
                <label for="name" class="form-label">Item name *</label>
                <input type="text" class="form-control" id="name" name="name" maxlength="150"
                       value="<?= htmlspecialchars($name) ?>" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category *</label>
                <input type="text" class="form-control" id="category" name="category" maxlength="100"
                       value="<?= htmlspecialchars($category) ?>" required>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity *</label>
                <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1"
                       value="<?= htmlspecialchars($quantity) ?>" required>
            </div>
            <div class="mb-4">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select" id="status" name="status" required>
                    <?php foreach ($statuses as $option): ?>
                        <option value="<?= htmlspecialchars($option) ?>" <?= $status === $option ? 'selected' : '' ?>>
                            <?= htmlspecialchars($option) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Item</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
