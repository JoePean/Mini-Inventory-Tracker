<?php
require_once __DIR__ . '/config/database.php';

$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$allowedStatuses = ['In Stock', 'Low Stock', 'Out of Stock'];

$sql = "SELECT id, name, category, quantity, status FROM items WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND name LIKE :search";
    $params['search'] = '%' . $search . '%';
}

if (in_array($statusFilter, $allowedStatuses, true)) {
    $sql .= " AND status = :status";
    $params['status'] = $statusFilter;
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$pageTitle = 'Inventory';
require_once __DIR__ . '/includes/header.php';

$notice = $_GET['message'] ?? '';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 page-heading">
    <div>
        <h1 class="h3 mb-1">Inventory</h1>
        <p class="text-muted mb-0">View, search and manage your inventory items.</p>
    </div>
    <a href="create.php" class="btn btn-primary">+ Add Item</a>
</div>

<?php if ($notice === 'created'): ?>
    <div class="alert alert-success">Item added successfully.</div>
<?php elseif ($notice === 'updated'): ?>
    <div class="alert alert-success">Item updated successfully.</div>
<?php elseif ($notice === 'deleted'): ?>
    <div class="alert alert-success">Item deleted successfully.</div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label">Search by item name</label>
                <input type="text" class="form-control" id="search" name="search"
                       value="<?= htmlspecialchars($search) ?>" placeholder="e.g. Laptop">
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Filter by status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($allowedStatuses as $status): ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= $statusFilter === $status ? 'selected' : '' ?>>
                            <?= htmlspecialchars($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">Search</button>
                <a href="index.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Items</h2>
            <span class="text-muted small"><?= count($items) ?> item(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Item name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($items) > 0): ?>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $badgeClass = 'bg-success';
                        if ($item['status'] === 'Low Stock') {
                            $badgeClass = 'bg-warning text-dark';
                        } elseif ($item['status'] === 'Out of Stock') {
                            $badgeClass = 'bg-danger';
                        }
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['category']) ?></td>
                            <td><?= (int) $item['quantity'] ?></td>
                            <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($item['status']) ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="edit.php?id=<?= (int) $item['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="delete.php" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this item?');">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No inventory items found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
