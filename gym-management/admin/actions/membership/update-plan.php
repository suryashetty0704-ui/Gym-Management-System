<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

require_once("../../../config/database.php");

$id = $_POST['id'] ?? null;
$name = $_POST['plan_name'] ?? '';
$price = $_POST['price'] ?? 0;
$duration = $_POST['duration_days'] ?? 0;
$desc = $_POST['description'] ?? '';

if (!$id) {
    echo json_encode(["status" => false, "message" => "Invalid ID"]);
    exit;
}

try {

    $stmt = $pdo->prepare("
        UPDATE membership_plans 
        SET plan_name = ?, price = ?, duration_days = ?, description = ?
        WHERE id = ?
    ");

    $stmt->execute([$name, $price, $duration, $desc, $id]);

    echo json_encode([
        "status" => true,
        "message" => "Plan updated successfully"
    ]);
} catch (Exception $e) {

    echo json_encode([
        "status" => false,
        "message" => $e->getMessage() // real error dikhega
    ]);
}
