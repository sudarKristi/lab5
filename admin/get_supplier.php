<?php
include '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit;
}

if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['success' => false, 'error' => 'ID is required']);
    exit;
}

$supplier_id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = ?");
$stmt->execute([$supplier_id]);
$supplier = $stmt->fetch(PDO::FETCH_ASSOC);

if ($supplier) {
    echo json_encode(['success' => true, 'supplier' => $supplier]);
} else {
    echo json_encode(['success' => false, 'error' => 'Supplier not found']);
}
?>