<?php
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, category, quantity, status FROM items WHERE id = :id");
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Edit Item';
require_once __DIR__ . '/includes/header.php';
?>
<div class="mb-3">
    <h1 class="h3 mb-1">Edit Inventory Item</h1>
    <p class="text-muted mb-0">Update the item details below.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="update.php">
            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Item name *</label>
                <input type="text" class="form-control" id="name" name="name" maxlength="150"
                       value="<?= htmlspecialchars($item['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category *</label>
                <input type="text" class="form-control" id="category" name="category" maxlength="100"
                       value="<?= htmlspecialchars($item['category']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity *</label>
                <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1"
                       value="<?= (int) $item['quantity'] ?>" required>
            </div>
            <div class="mb-4">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select" id="status" name="status" required>
                    <?php foreach (['In Stock', 'Low Stock', 'Out of Stock'] as $option): ?>
                        <option value="<?= htmlspecialchars($option) ?>" <?= $item['status'] === $option ? 'selected' : '' ?>>
                            <?= htmlspecialchars($option) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Item</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
