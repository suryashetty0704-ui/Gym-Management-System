<?php
session_start(); // Start session at the beginning
require_once("../../../config/database.php");
require_once("../../../config/app.php");

header('Content-Type: application/json');

try {
    // Get form data
    $member_name = $_POST['member_name'] ?? $_POST['name'] ?? '';
    $member_email   = $_POST['member_email'] ?? $_POST['email'] ?? '';
    $member_phone = $_POST['member_phone'] ?? $_POST['phone'] ?? '';
    $member_address = $_POST['member_address'] ?? $_POST['address'] ?? '';
    $member_gender  = $_POST['member_gender'] ?? $_POST['gender'] ?? '';
    $member_dob = $_POST['member_dob'] ?? '';
    $member_photo = $_FILES['profile_photo'] ?? null;
    $plan_id = $_POST['plan_id'] ?? '';
    // Get selected services
    $service_ids = $_POST['service_ids'] ?? [];

    // Validate required fields
    if (empty($member_name) || empty($member_phone)) {
        throw new Exception("Member name and phone are required");
    }
    /* ================= CHECK MEMBER EXISTS ================= */

    /* ================= CHECK MEMBER EXISTS ================= */

    $member_phone = trim($member_phone);
    $member_email = strtolower(trim($member_email));

    if (!empty($member_email)) {
        $check = $pdo->prepare("
        SELECT id FROM members 
        WHERE phone = ? OR LOWER(email) = ?
        LIMIT 1
    ");
        $check->execute([$member_phone, $member_email]);
    } else {
        $check = $pdo->prepare("
        SELECT id FROM members 
        WHERE phone = ?
        LIMIT 1
    ");
        $check->execute([$member_phone]);
    }

    $existing = $check->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        echo json_encode([
            "status" => "error",
            "message" => "Member already exists with this phone/email"
        ]);
        exit;
    }
    /* ===============================================================
       NEW FLOW: Store member data in SESSION instead of DB
       Member will be inserted ONLY after successful payment
    =============================================================== */

    // Handle photo upload temporarily
    $photo_path = null;
    if ($member_photo && $member_photo['error'] === 0) {
        $upload_dir = UPLOAD_PATH . "temp/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $photo_ext = pathinfo($member_photo['name'], PATHINFO_EXTENSION);
        $photo_name = "temp_" . uniqid() . "." . $photo_ext;
        $photo_path = $upload_dir . $photo_name;

        if (!move_uploaded_file($member_photo['tmp_name'], $photo_path)) {
            throw new Exception("Failed to upload photo");
        }
    }

    // Store member data in session (NOT in database yet)
    $_SESSION['temp_member'] = [
        'member_name' => $member_name,
        'member_email' => $member_email,
        'member_phone' => $member_phone,
        'member_address' => $member_address,
        'member_gender' => $member_gender,
        'member_dob' => $member_dob,


        'age' => $_POST['age'] ?? null,
        'plan_id' => $_POST['plan_id'] ?? null,
        'trainer_id' => $_POST['trainer_id'] ?? null,
        'join_date' => $_POST['join_date'] ?? date('Y-m-d'),
        'expire_date' => $_POST['expire_date'] ?? null,
        'emergency_contact' => $_POST['emergency_contact'] ?? null,
        'emergency_relation' => $_POST['emergency_relation'] ?? null,

        'member_photo' => $photo_path,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    // Store services in session
    $_SESSION['temp_services'] = $service_ids;

    // Return success with redirect to payment page
    echo json_encode([
        "status" => "redirect",
        "url" => ADMIN_URL . "pages/payments/add-payment.php"
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
