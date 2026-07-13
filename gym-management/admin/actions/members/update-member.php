<?php
require_once("../../../config/database.php");

header("Content-Type: application/json");

try {

    $id = $_POST['id'] ?? 0;

    if (!$id) {
        echo json_encode(["status" => "error", "message" => "ID missing"]);
        exit;
    }

    $stmt = $pdo->prepare("
        UPDATE members SET
            member_name = ?,
            phone = ?,
            plan_id = ?,
            trainer_id = ?,
            join_date = ?,
            status = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $_POST['member_name'],
        $_POST['phone'],
        $_POST['plan_id'] ?: null,
        $_POST['trainer_id'] ?: null,
        $_POST['join_date'],
        $_POST['status'],
        $id
    ]);

    echo json_encode(["status" => "success"]);
} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
