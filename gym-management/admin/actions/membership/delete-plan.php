<?php
require_once("../../../config/database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id"] ?? null;

    if (!$id) {
        echo json_encode([
            "status" => "error",
            "message" => "Plan ID missing"
        ]);
        exit;
    }

    try {

        //  Check: koi payment is plan ko refer toh nahi kar raha?
        $check = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE membership_plan_id = ?");
        $check->execute([$id]);
        $payment_count = (int)$check->fetchColumn();

        if ($payment_count > 0) {
            echo json_encode([
                "status"  => "error",
                "message" => "Cannot delete: this plan is used by {$payment_count} payment(s). Delete or reassign those payments first."
            ]);
            exit;
        }

        //  Transaction start (safe delete)
        $pdo->beginTransaction();

        //  Step 1: Members unlink karo
        $stmt1 = $pdo->prepare("
            UPDATE members
            SET plan_id = NULL
            WHERE plan_id = ?
        ");
        $stmt1->execute([$id]);

        //  Step 2: Plan delete karo
        $stmt2 = $pdo->prepare("
            DELETE FROM membership_plans
            WHERE id = ?
        ");
        $stmt2->execute([$id]);

        //  Commit
        $pdo->commit();

        echo json_encode([
            "status" => "success",
            "message" => "Plan deleted successfully"
        ]);
    } catch (PDOException $e) {

        //  Rollback agar error aaye
        $pdo->rollBack();

        echo json_encode([
            "status" => "error",
            "message" => "Delete failed: " . $e->getMessage()
        ]);
    }
}
