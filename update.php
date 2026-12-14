<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$allowedStatuses = ['In Stock', 'Low Stock', 'Out of Stock'];

if (!$id || $id < 1 || $name === '' || $category === '' ||
    $quantity === false || $quantity < 0 ||
    !in_array($status, $allowedStatuses, true)) {
    exit('Invalid item details. Go back and check the form.');
}

$stmt = $pdo->prepare(
    "UPDATE items
     SET name = :name, category = :category, quantity = :quantity, status = :status
     WHERE id = :id"
);
$stmt->execute([
    'name' => $name,
    'category' => $category,
    'quantity' => $quantity,
    'status' => $status,
    'id' => $id
]);

header('Location: index.php?message=updated');
exit;
