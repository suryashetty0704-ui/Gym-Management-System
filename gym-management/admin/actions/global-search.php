<?php

/**
 * ============================================================
 *  GLOBAL SEARCH API — FitCore Gym Management System
 *  File   : global-search.php
 *  Method : GET  ?q=<search_term>
 *  Returns: JSON grouped by entity type
 * ============================================================
 */

/* ── Bootstrap ──────────────────────────────────────────── */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Only logged-in admins may call this endpoint
// if (empty($_SESSION['admin_id'])) {
//     http_response_code(401);
//     echo json_encode(['error' => 'Unauthorized']);
//     exit;
// }

/* ── BASE_URL: Define once, use everywhere ───────────────── */
// Adjust this to your actual base URL (with trailing slash).
// Must match the subfolder your project lives in.
if (!defined('BASE_URL')) {
    define('BASE_URL', '/gym-management/');
}

// Shorthand page directory prefix – keeps redirect strings tidy
define('ADMIN_PAGES', BASE_URL . 'admin/pages/');

/* ── DB Config ───────────────────────────────────────────── */
// Replace with: require_once __DIR__ . '/../config/db.php';
$host   = 'localhost';
$dbname = 'gym_management_system';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

/* ── Response headers ────────────────────────────────────── */
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

/* ── Input sanitisation ──────────────────────────────────── */
$query = trim($_GET['q'] ?? '');

// Return empty groups immediately for blank / too-short queries
if (mb_strlen($query) < 2) {
    echo json_encode([
        'query'   => $query,
        'results' => [],
        'total'   => 0,
    ]);
    exit;
}

// Cap query length to prevent abuse
$query = mb_substr($query, 0, 100);

// Wildcard pattern for LIKE → %search%
$like = '%' . $query . '%';

/* ── Per-table result cap ────────────────────────────────── */
const LIMIT = 5;

/* ── Helper: build an admin page URL ────────────────────── */
/**
 * Returns an absolute URL to an admin page, e.g.
 *   adminUrl('members/manage-members.php', ['view_id' => 42])
 *   → "/admin/pages/members/manage-members.php?view_id=42"
 */
function adminUrl(string $page, array $params = []): string
{
    $url = ADMIN_PAGES . ltrim($page, '/');
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    return $url;
}

/* ── Helper: run a prepared statement and return rows ────── */
function dbSearch(PDO $pdo, string $sql, array $params): array
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/* ── Helper: highlight matched substring (HTML-safe) ─────── */
function highlight(string $haystack, string $needle): string
{
    if ($needle === '') {
        return htmlspecialchars($haystack, ENT_QUOTES);
    }
    $escaped  = htmlspecialchars($haystack, ENT_QUOTES);
    $safeNeed = preg_quote(htmlspecialchars($needle, ENT_QUOTES), '/');
    return preg_replace("/($safeNeed)/i", '<mark>$1</mark>', $escaped);
}

/* ── Helper: build a subtitle string from non-empty parts ── */
function subtitle(array $parts): string
{
    return implode(' · ', array_filter($parts, fn($p) => $p !== null && $p !== ''));
}


/* ============================================================
   1. MEMBERS
   Redirects → members/manage-members.php?view_id=ID
   ============================================================ */
$membersRaw = dbSearch(
    $pdo,
    "SELECT id, member_name, phone, email, status, join_date, expire_date
     FROM   members
     WHERE  member_name LIKE ?
         OR phone       LIKE ?
         OR email       LIKE ?
         OR id          LIKE ?
     ORDER BY
         CASE WHEN member_name LIKE ? THEN 0
              WHEN phone       LIKE ? THEN 1
              ELSE 2 END,
         id DESC
     LIMIT " . LIMIT,
    [$like, $like, $like, $like, $like, $like]
);

$members = array_map(fn($r) => [
    'id'           => $r['id'],
    'title'        => $r['member_name'],
    'subtitle'     => subtitle([
        $r['phone'],
        $r['email']       ?? null,
        'Expires: ' . ($r['expire_date'] ?? 'N/A'),
    ]),
    'badge'        => $r['status'],
    'badge_color'  => $r['status'] === 'active' ? 'green' : 'red',
    'icon'         => 'fa-user',
    'highlight'    => highlight($r['member_name'], $query),
    'redirect_url' => adminUrl('members/manage-members.php', ['view_id' => $r['id']]),
], $membersRaw);


/* ============================================================
   2. STAFF / TRAINERS
   Redirects → trainers/view-all-trainer.php?view_id=ID
   ============================================================ */
$staffRaw = dbSearch(
    $pdo,
    "SELECT id, staff_name, phone, email, role, specialization, status
     FROM   staff
     WHERE  staff_name     LIKE ?
         OR phone          LIKE ?
         OR email          LIKE ?
         OR role           LIKE ?
         OR specialization LIKE ?
         OR id             LIKE ?
     ORDER BY
         CASE WHEN staff_name LIKE ? THEN 0 ELSE 1 END,
         id DESC
     LIMIT " . LIMIT,
    [$like, $like, $like, $like, $like, $like, $like]
);

$staff = array_map(fn($r) => [
    'id'           => $r['id'],
    'title'        => $r['staff_name'],
    'subtitle'     => subtitle([
        $r['role']           ?? null,
        $r['specialization'] ? 'Spec: ' . $r['specialization'] : null,
        $r['phone']          ?? null,
    ]),
    'badge'        => $r['role'] ?? 'Staff',
    'badge_color'  => 'blue',
    'icon'         => 'fa-dumbbell',
    'highlight'    => highlight($r['staff_name'], $query),
    'redirect_url' => adminUrl('trainers/view-all-trainer.php', ['view_id' => $r['id']]),
], $staffRaw);


/* ============================================================
   3. PAYMENTS
   Redirects → payments/payment-history.php?view_id=ID
   ============================================================ */
$paymentsRaw = dbSearch(
    $pdo,
    "SELECT p.id, p.amount, p.final_price, p.payment_date,
            p.payment_method, p.payment_status,
            p.receipt_file, m.member_name, m.phone
     FROM   payments p
     LEFT JOIN members m ON m.id = p.member_id
     WHERE  m.member_name    LIKE ?
         OR m.phone          LIKE ?
         OR p.receipt_file   LIKE ?
         OR p.payment_method LIKE ?
         OR p.payment_status LIKE ?
         OR p.id             LIKE ?
         OR p.amount         LIKE ?
     ORDER BY p.id DESC
     LIMIT " . LIMIT,
    [$like, $like, $like, $like, $like, $like, $like]
);

$payments = array_map(fn($r) => [
    'id'           => $r['id'],
    'title'        => 'Payment #' . $r['id'] . ' — ₹' . number_format((float)($r['final_price'] ?? $r['amount']), 2),
    'subtitle'     => subtitle([
        'Member: ' . ($r['member_name'] ?? 'Guest'),
        ucfirst($r['payment_method']),
        ucfirst($r['payment_status']),
        $r['payment_date'],
    ]),
    'badge'        => $r['payment_status'],
    'badge_color'  => $r['payment_status'] === 'paid' ? 'green' : 'orange',
    'icon'         => 'fa-receipt',
    'highlight'    => highlight('Payment #' . $r['id'], $query),
    'redirect_url' => adminUrl('payments/payment-history.php', ['view_id' => $r['id']]),
], $paymentsRaw);


/* ============================================================
   4. MEMBERSHIP PLANS
   Redirects → membership/add-plan.php?view_id=ID
   (No standalone view page — redirecting to the plan management page)
   ============================================================ */
$plansRaw = dbSearch(
    $pdo,
    "SELECT id, plan_name, duration_days, price, description
     FROM   membership_plans
     WHERE  plan_name   LIKE ?
         OR description LIKE ?
         OR id          LIKE ?
     ORDER BY id DESC
     LIMIT " . LIMIT,
    [$like, $like, $like]
);

$plans = array_map(fn($r) => [
    'id'           => $r['id'],
    'title'        => trim($r['plan_name']),
    'subtitle'     => '₹' . number_format((float)$r['price'], 2) . ' · ' . $r['duration_days'] . ' days',
    'badge'        => 'Plan',
    'badge_color'  => 'purple',
    'icon'         => 'fa-id-card',
    'highlight'    => highlight(trim($r['plan_name']), $query),
    'redirect_url' => adminUrl('membership/add-plan.php', ['view_id' => $r['id']]),
], $plansRaw);


$products  = [];
$suppliers = [];
$sales     = [];
$inquiries = [];


$workoutPlans = [];
$dietPlans    = [];


$attendance = [];


/* ── Assemble grouped results ────────────────────────────── */
// Only include groups that have at least one hit
$results = array_filter([
    'members'          => $members,
    'staff'            => $staff,
    'payments'         => $payments,
    'membership_plans' => $plans,
    'products'         => $products,
    'suppliers'        => $suppliers,
    'sales'            => $sales,
    'inquiries'        => $inquiries,
    'workout_plans'    => $workoutPlans,
    'diet_plans'       => $dietPlans,
    'attendance'       => $attendance,
]);

$total = array_sum(array_map('count', $results));

/* ── Output ──────────────────────────────────────────────── */
echo json_encode([
    'query'   => $query,
    'results' => $results,
    'total'   => $total,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
