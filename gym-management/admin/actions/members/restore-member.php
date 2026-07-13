<?php
require_once(__DIR__ . "/../../../config/database.php");
require_once(__DIR__ . "/../../../helpers/recycle.php");

header('Content-Type: application/json');

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["status" => "error", "message" => "Missing id"]);
    exit;
}

if (restoreRecord($pdo, 'members', $id)) {
    echo json_encode(["status" => "success", "message" => "Member restored"]);
} else {
    echo json_encode(["status" => "error", "message" => "Restore failed"]);
}
