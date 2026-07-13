<?php

require_once("../../../config/database.php");
require_once("../../../helpers/recycle.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? null;

    if (!$id) {
        echo "Invalid ID";
        exit;
    }

    try {

        $deleted = softDelete($pdo, "members", $id);

        if ($deleted) {
            echo "success";
        } else {
            echo "Member not found";
        }
    } catch (PDOException $e) {
        echo "Database error";
    }
} else {
    echo "Invalid request";
}
