<?php

header('Content-Type: application/json');

require_once(__DIR__ . "/../../../config/database.php");

$name = trim($_POST['plan_name'] ?? '');
$price = $_POST['price'] ?? 0;
$duration = $_POST['duration_days'] ?? 0;
$desc = $_POST['description'] ?? '';

if (!$name) {
    echo json_encode([
        "status" => false,
        "message" => "Plan name required"
    ]);
    exit;
}

try {

    //  CHECK DUPLICATE
    $check = $pdo->prepare("SELECT id FROM membership_plans WHERE LOWER(plan_name) = LOWER(?)");
    $check->execute([$name]);

    if ($check->rowCount() > 0) {
        echo json_encode([
            "status" => false,
            "message" => "Plan already exists"
        ]);
        exit;
    }

    //  INSERT
    $stmt = $pdo->prepare("
        INSERT INTO membership_plans (plan_name, price, duration_days, description)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([$name, $price, $duration, $desc]);

    echo json_encode([
        "status" => true,
        "message" => "Plan created successfully"
    ]);
} catch (Exception $e) {

    echo json_encode([
        "status" => false,
        "message" => "Something went wrong"
    ]);
}
