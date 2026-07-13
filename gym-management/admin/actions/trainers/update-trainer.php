<?php
require_once(__DIR__ . "/../../../config/database.php");

header('Content-Type: application/json');

$id              = $_POST['id']              ?? null;
$name            = trim($_POST['name']            ?? '');
$phone           = trim($_POST['phone']           ?? '');
$experience_year = $_POST['experience_year'] ?? null;
$specialization  = trim($_POST['specialization']  ?? '');
$status          = $_POST['status']          ?? 'Active';

if (!$id || $name === '' || $phone === '') {
    echo json_encode(["status" => false, "message" => "Missing required fields"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE staff
        SET staff_name = ?, phone = ?, experience_year = ?, specialization = ?, status = ?
        WHERE id = ? AND role = 'Trainer'
    ");
    $stmt->execute([$name, $phone, $experience_year, $specialization, $status, $id]);

    echo json_encode(["status" => true, "message" => "Trainer updated"]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Update failed"]);
}
