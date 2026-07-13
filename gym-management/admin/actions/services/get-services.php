<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, plan_name, service_type, duration_days, price, description FROM service_plans ORDER BY id DESC");
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($plans);
} catch (PDOException $e) {
    echo json_encode([]);
}
