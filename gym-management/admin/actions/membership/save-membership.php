<?php

require_once("../../../config/database.php");
require_once("../../../helpers/notification-helper.php");

header('Content-Type: application/json');

try {

    //  GET DATA
    $member_id = $_POST['member_id'];
    $plan_id = $_POST['membership_plan_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $amount = $_POST['amount_paid'];
    $status = $_POST['payment_status'];

    //  INSERT MEMBERSHIP
    $stmt = $pdo->prepare("
        INSERT INTO member_memberships 
        (member_id, membership_plan_id, start_date, end_date, amount_paid, payment_status)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $member_id,
        $plan_id,
        $start_date,
        $end_date,
        $amount,
        $status
    ]);

    //  INSERT NOTIFICATION
    createNotification(
        $pdo,
        $member_id,
        "Membership Activated",
        "Your membership has been activated successfully.",
        "membership"
    );

    //  RESPONSE
    echo json_encode([
        "status" => "success",
        "message" => "Membership assigned successfully!"
    ]);
} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
