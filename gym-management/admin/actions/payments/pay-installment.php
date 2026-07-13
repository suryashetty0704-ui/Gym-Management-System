<?php
require_once("../../../config/database.php");

$id = $_POST['id'] ?? null;

if (!$id) {
    echo "error";
    exit;
}

$stmt = $pdo->prepare("
    UPDATE payment_installments 
    SET status = 'paid',
        paid_date = NOW()
    WHERE id = ?
");

if ($stmt->execute([$id])) {
    echo "success";
} else {
    echo "error";
}
