<?php
require_once(__DIR__ . "/../../../config/database.php");

header('Content-Type: application/json');

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["status" => false, "message" => "Missing id"]);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM staff WHERE id = ? AND role = 'Trainer'");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => true, "message" => "Trainer removed"]);
    } else {
        echo json_encode(["status" => false, "message" => "Trainer not found"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Delete failed"]);
}
