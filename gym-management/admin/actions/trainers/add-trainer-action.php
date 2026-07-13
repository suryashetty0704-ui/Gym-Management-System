<?php
require_once(__DIR__ . "/../../../config/database.php");

header('Content-Type: application/json');

$staff_name      = trim($_POST['staff_name']      ?? '');
$phone           = trim($_POST['phone']           ?? '');
$email           = trim($_POST['email']           ?? '');
$specialization  = trim($_POST['specialization']  ?? '');
$experience_year = $_POST['experience_year'] ?? 0;
$salary          = $_POST['salary']          ?? 0;
$joining_date    = $_POST['joining_date']    ?? date('Y-m-d');
$password        = $_POST['password']        ?? '';
$status          = !empty($_POST['status']) ? 'Active' : 'Inactive';

if ($staff_name === '' || $phone === '' || $password === '') {
    echo json_encode(["status" => "error", "message" => "Name, phone and password are required"]);
    exit;
}

$imageName = "";
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
    $folder = __DIR__ . "/../../../assets/uploads/staff/trainers/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);

    $imageName = time() . "_" . basename($_FILES['profile_image']['name']);
    if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $folder . $imageName)) {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
        exit;
    }
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO staff
        (staff_name, role, profile_image, phone, email, specialization, experience_year, salary, joining_date, password, status)
        VALUES (?, 'Trainer', ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $staff_name,
        $imageName,
        $phone,
        $email,
        $specialization,
        $experience_year,
        $salary,
        $joining_date,
        password_hash($password, PASSWORD_DEFAULT),
        $status,
    ]);

    echo json_encode(["status" => "success", "message" => "Trainer added successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Add failed: " . $e->getMessage()]);
}
