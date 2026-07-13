<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

header('Content-Type: application/json');

$trainer_id  = $_POST['trainer_id']   ?? null;
$member_ids  = $_POST['member_ids']   ?? [];

if (!$trainer_id || empty($member_ids)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing data']);
    exit;
}

// Validate trainer exists and is active
$chk = $pdo->prepare("SELECT id FROM staff WHERE id = ? AND role = 'Trainer' AND status = 'Active'");
$chk->execute([$trainer_id]);
if (!$chk->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid trainer']);
    exit;
}

// Sanitize member IDs (only integers)
$member_ids = array_filter($member_ids, fn($id) => ctype_digit((string)$id));
$member_ids = array_values($member_ids);

if (empty($member_ids)) {
    echo json_encode(['status' => 'error', 'message' => 'No valid member IDs']);
    exit;
}

// Build placeholders for IN clause
$placeholders = implode(',', array_fill(0, count($member_ids), '?'));
$params = array_merge([$trainer_id], $member_ids);

$stmt = $pdo->prepare("UPDATE members SET trainer_id = ? WHERE id IN ($placeholders)");
$stmt->execute($params);

echo json_encode([
    'status'  => 'success',
    'updated' => $stmt->rowCount()
]);
