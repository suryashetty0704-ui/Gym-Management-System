<?php

header("Content-Type: application/json");

require_once(__DIR__ . "/../../../config/database.php");

$stmt = $pdo->query("SELECT * FROM membership_plans ORDER BY id DESC");

$plans = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($plans);
