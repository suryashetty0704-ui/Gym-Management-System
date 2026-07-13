<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request method.']);
    exit;
}

$id            = intval($_POST['id']            ?? 0);
$plan_name     = trim($_POST['plan_name']        ?? '');
$service_type  = trim($_POST['service_type']    ?? '');
$duration_days = intval($_POST['duration_days'] ?? 0);
$price         = floatval($_POST['price']        ?? 0);
$description   = trim($_POST['description']     ?? '');

if (!$id || !$plan_name || $duration_days <= 0 || $price <= 0) {
    echo json_encode(['status' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE service_plans SET plan_name=?, service_type=?, duration_days=?, price=?, description=? WHERE id=?");
    $stmt->execute([$plan_name, $service_type, $duration_days, $price, $description, $id]);
    echo json_encode(['status' => true, 'message' => 'Service plan updated successfully.']);
} catch (PDOException $e) {
    echo json_encode(['status' => false, 'message' => 'Failed to update plan: ' . $e->getMessage()]);
}
