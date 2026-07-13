<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

//  FIX: PDO ko mysqli jaisa use karne ke liye
$conn = $pdo;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

/* ─── AUTH CHECK ─── */
if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized.']);
    exit;
}

$adminId = (int) $_SESSION['admin_id'];

/* ─── PHOTO UPLOAD ─── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'photo') {
    handlePhotoUpload($conn, $adminId);
    exit;
}

/* ─── ONLY POST ALLOWED ─── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

/* ─── JSON INPUT ─── */
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data) || empty($data['action'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

/* ─── ROUTING ─── */
switch ($data['action']) {
    case 'profile':
        updateProfile($conn, $adminId, $data);
        break;

    case 'password':
        updatePassword($conn, $adminId, $data);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}

exit;


/* ================= PROFILE UPDATE ================= */
function updateProfile($conn, $adminId, $data)
{
    $first = trim($data['first_name'] ?? '');
    $last  = trim($data['last_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $phone = trim($data['phone'] ?? '');

    if (!$first) {
        echo json_encode(['status' => 'error', 'message' => 'First name required']);
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email']);
        return;
    }

    $name = $first . ' ' . $last;

    $stmt = $conn->prepare("UPDATE admins SET name=?, email=?, phone=? WHERE id=?");
    $stmt->execute([$name, $email, $phone, $adminId]);

    $_SESSION['admin_name']  = $name;
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_phone'] = $phone;

    echo json_encode([
        'status' => 'success',
        'message' => 'Profile updated',
        'name'   => $name
    ]);
}


/* ================= PASSWORD UPDATE ================= */
function updatePassword($conn, $adminId, $data)
{
    $old = $data['old_password'] ?? '';
    $new = $data['new_password'] ?? '';

    if (!$old || !$new) {
        echo json_encode(['status' => 'error', 'message' => 'All fields required']);
        return;
    }

    if (strlen($new) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'Password too short']);
        return;
    }

    $stmt = $conn->prepare("SELECT password FROM admins WHERE id=?");
    $stmt->execute([$adminId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || !password_verify($old, $row['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Wrong password']);
        return;
    }

    $hash = password_hash($new, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
    $stmt->execute([$hash, $adminId]);

    echo json_encode(['status' => 'success', 'message' => 'Password updated']);
}


/* ================= PHOTO UPLOAD ================= */
function handlePhotoUpload($conn, $adminId)
{
    if (empty($_FILES['photo'])) {
        echo json_encode(['status' => 'error', 'message' => 'No file']);
        return;
    }

    $file = $_FILES['photo'];

    if ($file['error'] !== 0) {
        echo json_encode(['status' => 'error', 'message' => 'Upload error']);
        return;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = 'admin_' . $adminId . '_' . time() . '.' . $ext;
    $dir = __DIR__ . '/../../assets/uploads/admin/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $path = $dir . $name;

    // upload file only once
    move_uploaded_file($file['tmp_name'], $path);

    // save correct path
    $dbPath = 'uploads/admin/' . $name;

    $stmt = $conn->prepare("UPDATE admins SET photo=? WHERE id=?");
    $stmt->execute([$dbPath, $adminId]);

    $_SESSION['admin_photo'] = $dbPath;

    echo json_encode([
        'status' => 'success',
        'path' => $dbPath
    ]);
}
