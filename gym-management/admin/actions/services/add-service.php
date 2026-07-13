<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request method.']);
    exit;
}

$plan_name     = trim($_POST['plan_name']       ?? '');
$service_type  = trim($_POST['service_type']    ?? '');
$duration_days = intval($_POST['duration_days'] ?? 0);
$price         = floatval($_POST['price']        ?? 0);
$description   = trim($_POST['description']     ?? '');

if (!$plan_name || !$service_type || $duration_days <= 0 || $price <= 0) {
    echo json_encode(['status' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO service_plans (plan_name, service_type, duration_days, price, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$plan_name, $service_type, $duration_days, $price, $description]);
    echo json_encode(['status' => true, 'message' => 'Service plan created successfully.']);
} catch (PDOException $e) {
    echo json_encode(['status' => false, 'message' => 'Failed to create plan: ' . $e->getMessage()]);
}
