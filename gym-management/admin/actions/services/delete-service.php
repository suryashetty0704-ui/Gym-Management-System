<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request method.']);
    exit;
}

$id = intval($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode(['status' => false, 'message' => 'Invalid plan ID.']);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM service_plans WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['status' => true, 'message' => 'Service plan deleted successfully.']);
} catch (PDOException $e) {
    echo json_encode(['status' => false, 'message' => 'Failed to delete plan: ' . $e->getMessage()]);
}
