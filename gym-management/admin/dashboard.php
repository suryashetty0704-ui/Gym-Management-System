<?php
require_once(__DIR__ . "/../config/app.php");
require_once(__DIR__ . "/../middleware/auth.php");
require_once("../config/database.php");
$page_name = "dashboard";

/* ══════════════════════════════════════════════
   CSV EXPORT HANDLER (must run before any output)
   ══════════════════════════════════════════════ */
if (isset($_GET['export_csv'])) {
    $exp_from = !empty($_GET['from_date']) ? $_GET['from_date'] : null;
    $exp_to   = !empty($_GET['to_date'])   ? $_GET['to_date']   : null;

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="dashboard_report.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

    /* ── Members ── */
    fputcsv($out, ['=== MEMBERS ===']);
    fputcsv($out, ['ID', 'Name', 'Email', 'Join Date', 'Plan', 'Expire Date', 'Status', 'Trainer']);

    $mem_sql = "SELECT m.id, m.member_name, m.email, m.join_date,
                       COALESCE(mp.plan_name,'—') AS plan_name,
                       m.expire_date, m.status,
                       COALESCE(s.staff_name,'—') AS trainer_name
                FROM members m
                LEFT JOIN membership_plans mp ON m.plan_id = mp.id
                LEFT JOIN staff s ON m.trainer_id = s.id
                WHERE m.is_deleted = 0";
    $mem_params = [];
    if ($exp_from) {
        $mem_sql .= " AND DATE(m.created_at) >= ?";
        $mem_params[] = $exp_from;
    }
    if ($exp_to) {
        $mem_sql .= " AND DATE(m.created_at) <= ?";
        $mem_params[] = $exp_to;
    }
    $mem_sql .= " ORDER BY m.created_at DESC";
    try {
        $ms = $pdo->prepare($mem_sql);
        $ms->execute($mem_params);
        foreach ($ms->fetchAll(PDO::FETCH_ASSOC) as $row) {
            fputcsv($out, [
                $row['id'],
                $row['member_name'],
                $row['email'],
                $row['join_date'],
                $row['plan_name'],
                $row['expire_date'] ?? '—',
                $row['status'] ?? '—',
                $row['trainer_name']
            ]);
        }
    } catch (PDOException $e) {
    }

    fputcsv($out, []);

    /* ── Payments ── */
    fputcsv($out, ['=== PAYMENTS ===']);
    fputcsv($out, ['ID', 'Member', 'Plan', 'Amount (INR)', 'Date', 'Method', 'Status']);

    $pay_sql = "SELECT p.id, COALESCE(m.member_name,'—') AS member_name,
                       COALESCE(mp.plan_name,'—') AS plan_name,
                       p.final_price, p.payment_date, p.payment_method, p.payment_status
                FROM payments p
                LEFT JOIN members m ON p.member_id = m.id
                LEFT JOIN membership_plans mp ON p.membership_plan_id = mp.id
                WHERE 1=1";
    $pay_params = [];
    if ($exp_from) {
        $pay_sql .= " AND p.payment_date >= ?";
        $pay_params[] = $exp_from;
    }
    if ($exp_to) {
        $pay_sql .= " AND p.payment_date <= ?";
        $pay_params[] = $exp_to;
    }
    $pay_sql .= " ORDER BY p.created_at DESC";
    try {
        $ps = $pdo->prepare($pay_sql);
        $ps->execute($pay_params);
        foreach ($ps->fetchAll(PDO::FETCH_ASSOC) as $row) {
            fputcsv($out, [
                $row['id'],
                $row['member_name'],
                $row['plan_name'],
                number_format((float)$row['final_price'], 2),
                $row['payment_date'],
                $row['payment_method'],
                $row['payment_status']
            ]);
        }
    } catch (PDOException $e) {
    }

    fputcsv($out, []);

    /* ── Revenue Summary ── */
    fputcsv($out, ['=== REVENUE SUMMARY ===']);
    fputcsv($out, ['Month', 'Revenue (INR)']);

    $rev_sql = "SELECT DATE_FORMAT(p.payment_date,'%b %Y') AS lbl,
                       COALESCE(SUM(p.final_price),0) AS rev
                FROM payments p WHERE p.payment_status = 'paid'";
    $rev_params = [];
    if ($exp_from) {
        $rev_sql .= " AND p.payment_date >= ?";
        $rev_params[] = $exp_from;
    }
    if ($exp_to) {
        $rev_sql .= " AND p.payment_date <= ?";
        $rev_params[] = $exp_to;
    }
    $rev_sql .= " GROUP BY YEAR(p.payment_date), MONTH(p.payment_date), lbl ORDER BY YEAR(p.payment_date) ASC, MONTH(p.payment_date) ASC";
    try {
        $rs = $pdo->prepare($rev_sql);
        $rs->execute($rev_params);
        foreach ($rs->fetchAll(PDO::FETCH_ASSOC) as $row) {
            fputcsv($out, [$row['lbl'], number_format((float)$row['rev'], 2)]);
        }
    } catch (PDOException $e) {
    }

    fclose($out);
    exit;
}

/* ══════════════════════════════════════════════
   DATE RANGE FILTER
   ══════════════════════════════════════════════ */
$filter_from = !empty($_GET['from_date']) ? $_GET['from_date'] : null;
$filter_to   = !empty($_GET['to_date'])   ? $_GET['to_date']   : null;

// Prepare end-of-day for 'to' date when using DATE() comparison
$filter_to_end = $filter_to ? $filter_to . ' 23:59:59' : null;

/* ══════════════════════════════════════════════
   HELPER — safe single-column fetch
   ══════════════════════════════════════════════ */
if (!function_exists('dbScalar')) {
    function dbScalar(PDO $pdo, string $sql, array $params = [], $default = 0)
    {
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $val = $stmt->fetchColumn();
            return ($val === false || $val === null) ? $default : $val;
        } catch (PDOException $e) {
            return $default;
        }
    }
}

/* ══════════════════════════════════════════════
   REUSABLE DATE FILTER CONDITIONS
   ══════════════════════════════════════════════ */
$memberFilterSql = '';
$memberFilterParams = [];
$paymentFilterSql = '';
$paymentFilterParams = [];
$attendanceFilterSql = '';
$attendanceFilterParams = [];

if ($filter_from && $filter_to) {
    // Use DATE() with BETWEEN for inclusive full-day range
    $memberFilterSql = " AND DATE(created_at) BETWEEN ? AND ?";
    $memberFilterParams = [$filter_from, $filter_to];

    $paymentFilterSql = " AND DATE(payment_date) BETWEEN ? AND ?";
    $paymentFilterParams = [$filter_from, $filter_to];

    $attendanceFilterSql = " AND DATE(attendance_date) BETWEEN ? AND ?";
    $attendanceFilterParams = [$filter_from, $filter_to];
} elseif ($filter_from) {
    $memberFilterSql = " AND DATE(created_at) >= ?";
    $memberFilterParams = [$filter_from];

    $paymentFilterSql = " AND DATE(payment_date) >= ?";
    $paymentFilterParams = [$filter_from];

    $attendanceFilterSql = " AND DATE(attendance_date) >= ?";
    $attendanceFilterParams = [$filter_from];
} elseif ($filter_to) {
    $memberFilterSql = " AND DATE(created_at) <= ?";
    $memberFilterParams = [$filter_to];

    $paymentFilterSql = " AND DATE(payment_date) <= ?";
    $paymentFilterParams = [$filter_to];

    $attendanceFilterSql = " AND DATE(attendance_date) <= ?";
    $attendanceFilterParams = [$filter_to];
}

/* ══════════════════════════════════════════════
   KPI QUERIES — FULLY FIXED WITH DATE FILTER
   ══════════════════════════════════════════════ */
/* ══════════════════════════════════════════════
   KPI QUERIES — FULLY FIXED WITH DATE FILTER
   ══════════════════════════════════════════════ */

/* 1. Total members (strict date filter on created_at) */
$total_members = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE is_deleted=0" . $memberFilterSql,
    $memberFilterParams
);

/* 2. Active members (strict date filter) */
$active_members = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE LOWER(status) = 'active' AND is_deleted = 0" . $memberFilterSql,
    $memberFilterParams
);

/* 3. Expired members — relative to selected range end or current date */
if ($filter_to) {
    $expired_members = dbScalar($pdo, "
        SELECT COUNT(*) FROM members 
        WHERE is_deleted = 0 AND expire_date IS NOT NULL AND DATE(expire_date) < ?
    ", [$filter_to]);
} else {
    $expired_members = dbScalar($pdo, "
        SELECT COUNT(*) FROM members 
        WHERE is_deleted = 0 AND expire_date IS NOT NULL AND DATE(expire_date) < CURDATE()
    ");
}

/* 4. Monthly / filtered revenue */
if ($filter_from || $filter_to) {
    $monthly_revenue = dbScalar(
        $pdo,
        "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='paid'" . $paymentFilterSql,
        $paymentFilterParams
    );
} else {
    $monthly_revenue = dbScalar($pdo, "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE()) AND payment_status='paid'");
}

/* 5. Inactive staff */
$blocked_trainers = dbScalar($pdo, "
    SELECT COUNT(*) FROM staff WHERE status = 'Blocked' AND role = 'Trainer'
");

/* 6. Trainers */
$trainers_count = dbScalar($pdo, "SELECT COUNT(*) FROM staff WHERE status = 'Active' AND role = 'Trainer'");

/* 7. Total trainers count */
$total_trainers = dbScalar($pdo, "SELECT COUNT(*) FROM staff WHERE role = 'Trainer'");

/* 8. Attendance */
if ($filter_from || $filter_to) {
    $today_attendance = dbScalar(
        $pdo,
        "SELECT COUNT(*) FROM attendance WHERE is_deleted=0" . $attendanceFilterSql,
        $attendanceFilterParams
    );
} else {
    $today_attendance = dbScalar($pdo, "SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND is_deleted=0");
}

/* 9. Pending payments */
$pending_count = dbScalar(
    $pdo,
    "SELECT COUNT(DISTINCT member_id) FROM payments WHERE payment_status='pending'" . $paymentFilterSql,
    $paymentFilterParams
);

/* ══════════════════════════════════════════════
   NEW KPI QUERIES (10–40)
   ══════════════════════════════════════════════ */

/* 10. Blocked members (strict date filter) */
$blocked_members = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE status='blocked' AND is_deleted=0" . $memberFilterSql,
    $memberFilterParams
);

/* 11. Expiring in 7 days (relative to filter end or current date) */
if ($filter_to) {
    $expiring_7d = dbScalar(
        $pdo,
        "SELECT COUNT(*) FROM members WHERE expire_date BETWEEN ? AND DATE_ADD(?, INTERVAL 7 DAY) AND is_deleted=0" . $memberFilterSql,
        array_merge([$filter_to, $filter_to], $memberFilterParams)
    );
} else {
    $expiring_7d = dbScalar($pdo, "SELECT COUNT(*) FROM members WHERE expire_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND is_deleted=0");
}

/* 12. Expiring in 30 days */
if ($filter_to) {
    $expiring_30d = dbScalar(
        $pdo,
        "SELECT COUNT(*) FROM members WHERE expire_date BETWEEN ? AND DATE_ADD(?, INTERVAL 30 DAY) AND is_deleted=0" . $memberFilterSql,
        array_merge([$filter_to, $filter_to], $memberFilterParams)
    );
} else {
    $expiring_30d = dbScalar($pdo, "SELECT COUNT(*) FROM members WHERE expire_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND is_deleted=0");
}

/* 13. New members (always current month, ignores date filter) */
$new_this_month = dbScalar($pdo, "SELECT COUNT(*) FROM members WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE()) AND is_deleted=0");

/* 14. Members without trainer (strict date filter) */
$no_trainer = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE trainer_id IS NULL AND is_deleted=0 AND status='active'" . $memberFilterSql,
    $memberFilterParams
);

/* 15. Members with plan assigned (strict date filter) */
$with_plan = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE plan_id IS NOT NULL AND is_deleted=0" . $memberFilterSql,
    $memberFilterParams
);

/* 16. Payment




















(no attendance in last 30 days) */
$paid_transactions = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM payments 
     WHERE payment_status = 'paid'
     AND DATE(payment_date) BETWEEN ? AND ?",
    [$filter_from, $filter_to]
);

/* 17. Male members (strict date filter) */
$male_members = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE gender='male' AND is_deleted=0" . $memberFilterSql,
    $memberFilterParams
);

/* 18. Female members (strict date filter) */
$female_members = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM members WHERE gender='female' AND is_deleted=0" . $memberFilterSql,
    $memberFilterParams
);

/* 19. Payment success rate % (respects payment filter) */
$total_payments_all  = dbScalar($pdo, "SELECT COUNT(*) FROM payments WHERE 1=1" . $paymentFilterSql, $paymentFilterParams);
$paid_payments_all   = dbScalar($pdo, "SELECT COUNT(*) FROM payments WHERE payment_status='paid'" . $paymentFilterSql, $paymentFilterParams);
$payment_success_rate = $total_payments_all > 0 ? round(($paid_payments_all / $total_payments_all) * 100, 1) : 0;

/* 20. Average transaction value */
$avg_transaction = dbScalar(
    $pdo,
    "SELECT COALESCE(AVG(final_price),0) FROM payments WHERE payment_status='paid'" . $paymentFilterSql,
    $paymentFilterParams
);

/* 21. Total discount given */
$total_discount = dbScalar(
    $pdo,
    "SELECT COALESCE(SUM(discount),0) FROM payments WHERE payment_status='paid'" . $paymentFilterSql,
    $paymentFilterParams
);

/* 22. Total payment transactions (paid) */
$total_paid_txns = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM payments WHERE payment_status='paid'" . $paymentFilterSql,
    $paymentFilterParams
);

/* 23. Cash payments count */
$cash_payments = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM payments WHERE payment_method='cash' AND payment_status='paid'" . $paymentFilterSql,
    $paymentFilterParams
);

/* 24. UPI payments count */
$upi_payments = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM payments WHERE payment_method='upi' AND payment_status='paid'" . $paymentFilterSql,
    $paymentFilterParams
);

/* 25. Total attendance (respects attendance filter) */
$attendanceFilterSql = "";
$attendanceFilterParams = [];

if (!empty($filter_from) && !empty($filter_to)) {
    $attendanceFilterSql = " AND DATE(attendance_date) BETWEEN ? AND ?";
    $attendanceFilterParams = [$filter_from, $filter_to];
}

$total_attendance = dbScalar(
    $pdo,
    "SELECT COUNT(*) FROM attendance WHERE is_deleted=0" . $attendanceFilterSql,
    $attendanceFilterParams
);
/* 26. Average daily attendance */
if ($filter_from && $filter_to) {
    $daysDiff = (strtotime($filter_to) - strtotime($filter_from)) / (60 * 60 * 24) + 1;
    $totalAtt = dbScalar(
        $pdo,
        "SELECT COUNT(*) FROM attendance WHERE is_deleted=0" . $attendanceFilterSql,
        $attendanceFilterParams
    );
    $avg_daily_att = $daysDiff > 0 ? round($totalAtt / $daysDiff, 1) : 0;
} else {
    $avg_daily_att = dbScalar($pdo, "SELECT COALESCE(ROUND(COUNT(*)/30,1),0) FROM attendance WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND is_deleted=0");
}

/* 27. Members who attended */
if ($filter_from || $filter_to) {
    $attended_today = dbScalar(
        $pdo,
        "SELECT COUNT(DISTINCT member_id) FROM attendance WHERE is_deleted=0" . $attendanceFilterSql,
        $attendanceFilterParams
    );
} else {
    $attended_today = dbScalar($pdo, "SELECT COUNT(DISTINCT member_id) FROM attendance WHERE attendance_date = CURDATE() AND is_deleted=0");
}

/* 28. Members who never attended (all-time) */
$absent_members = dbScalar($pdo, "
    SELECT COUNT(*) 
    FROM members m
    WHERE m.is_deleted = 0
    AND DATE(m.created_at) BETWEEN ? AND ?
    AND m.id NOT IN (
        SELECT DISTINCT member_id 
        FROM attendance 
        WHERE is_deleted = 0
        AND DATE(attendance_date) BETWEEN ? AND ?
    )
", [$filter_from, $filter_to, $filter_from, $filter_to]);
/* 29. Workout plans */
$workout_plans = dbScalar($pdo, "SELECT COUNT(*) FROM workout_plans");

/* 30. Total revenue (respects payment filter) */
$total_revenue = dbScalar(
    $pdo,
    "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='paid'" . $paymentFilterSql,
    $paymentFilterParams
);

/* 31. Avg members per trainer (respects member filter) */
$avg_mem_per_trainer = 0;
if ($trainers_count > 0) {
    $assigned = dbScalar(
        $pdo,
        "SELECT COUNT(*) FROM members WHERE trainer_id IS NOT NULL AND is_deleted=0 AND status='active'" . $memberFilterSql,
        $memberFilterParams
    );
    $avg_mem_per_trainer = round($assigned / $trainers_count, 1);
}

/* 32. Diet plans count */
$diet_plans_count = dbScalar($pdo, "SELECT COUNT(*) FROM diet_plans WHERE is_deleted=0");

/* 33. Total membership plans */
$total_plans = dbScalar($pdo, "SELECT COUNT(*) FROM membership_plans");

/* 34. Most popular plan (respects member filter) */
$popular_plan = '—';
try {
    $sql = "SELECT mp.plan_name, COUNT(m.id) AS cnt FROM members m
        JOIN membership_plans mp ON m.plan_id = mp.id
        WHERE m.is_deleted=0" . $memberFilterSql . " GROUP BY mp.id, mp.plan_name ORDER BY cnt DESC LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($memberFilterParams);
    $ppRow = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($ppRow) $popular_plan = $ppRow['plan_name'];
} catch (PDOException $e) {
}

/* 35. Revenue this week */
if ($filter_from || $filter_to) {
    $revenue_this_week = dbScalar(
        $pdo,
        "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='paid'" . $paymentFilterSql,
        $paymentFilterParams
    );
} else {
    $revenue_this_week = dbScalar($pdo, "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='paid' AND YEARWEEK(payment_date,1)=YEARWEEK(CURDATE(),1)");
}

/* 36. Revenue last month (global) */
$revenue_last_month = dbScalar($pdo, "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='paid'
    AND MONTH(payment_date)=MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))
    AND YEAR(payment_date)=YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))");

/* 37. Month-over-month growth % */
$current_month_revenue = dbScalar($pdo, "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='paid' AND MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())");
$mom_growth = 0;
if ($revenue_last_month > 0) {
    $mom_growth = round((($current_month_revenue - $revenue_last_month) / $revenue_last_month) * 100, 1);
}
$mom_growth_str = ($mom_growth >= 0 ? '+' : '') . $mom_growth . '%';

// ... (rest of the dashboard HTML remains unchanged)
// new member gym overview
$new_members = dbScalar(
    $pdo,
    "SELECT COUNT(*) 
     FROM members 
     WHERE is_deleted = 0
     AND DATE(created_at) BETWEEN ? AND ?",
    [$filter_from, $filter_to]
);
/* ══════════════════════════════════════════════
   CHART DATA
   ══════════════════════════════════════════════ */
try {
    $rev_sql_c = "SELECT DATE_FORMAT(p.payment_date,'%b') AS lbl, MONTH(p.payment_date) AS m, YEAR(p.payment_date) AS y, COALESCE(SUM(p.final_price),0) AS rev FROM payments p WHERE p.payment_status='paid'";
    $rev_params_c = [];
    if ($filter_from || $filter_to) {
        if ($filter_from) {
            $rev_sql_c .= " AND p.payment_date >= ?";
            $rev_params_c[] = $filter_from;
        }
        if ($filter_to) {
            $rev_sql_c .= " AND p.payment_date <= ?";
            $rev_params_c[] = $filter_to;
        }
    } else {
        $rev_sql_c .= " AND p.payment_date >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)";
    }
    $rev_sql_c .= " GROUP BY y, m, lbl ORDER BY y ASC, m ASC";
    $rev_stmt = $pdo->prepare($rev_sql_c);
    $rev_stmt->execute($rev_params_c);
    $rev_rows = $rev_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $rev_rows = [];
}
$rev_labels = json_encode(array_column($rev_rows, 'lbl'));
$rev_data   = json_encode(array_map(fn($r) => (float)$r['rev'], $rev_rows));

try {
    $grow_sql = "SELECT DATE_FORMAT(m.created_at,'%b') AS lbl, YEAR(m.created_at) AS y, MONTH(m.created_at) AS mo, COUNT(*) AS cnt FROM members m WHERE m.is_deleted=0";
    $grow_params_c = [];
    if ($filter_from || $filter_to) {
        if ($filter_from) {
            $grow_sql .= " AND DATE(m.created_at) >= ?";
            $grow_params_c[] = $filter_from;
        }
        if ($filter_to) {
            $grow_sql .= " AND DATE(m.created_at) <= ?";
            $grow_params_c[] = $filter_to;
        }
    } else {
        $grow_sql .= " AND m.created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)";
    }
    $grow_sql .= " GROUP BY y, mo, lbl ORDER BY y ASC, mo ASC";
    $grow_stmt = $pdo->prepare($grow_sql);
    $grow_stmt->execute($grow_params_c);
    $grow_rows = $grow_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $grow_rows = [];
}
$grow_labels = json_encode(array_column($grow_rows, 'lbl'));
$grow_data   = json_encode(array_map(fn($r) => (int)$r['cnt'], $grow_rows));

try {
    $plan_rows = $pdo->query(
        "SELECT mp.plan_name, COUNT(m.id) AS cnt FROM members m
         JOIN membership_plans mp ON m.plan_id = mp.id
         WHERE m.is_deleted=0 GROUP BY mp.id, mp.plan_name ORDER BY cnt DESC"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $plan_rows = [];
}
$plan_labels = json_encode(array_column($plan_rows, 'plan_name'));
$plan_data   = json_encode(array_map(fn($r) => (int)$r['cnt'], $plan_rows));

/* ══════════════════════════════════════════════
   ALERTS
   ══════════════════════════════════════════════ */
try {
    $expiring_stmt = $pdo->query(
        "SELECT m.member_name, COALESCE(mp.plan_name,'—') AS plan_name, m.expire_date
         FROM members m LEFT JOIN membership_plans mp ON m.plan_id = mp.id
         WHERE m.expire_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND m.is_deleted=0
         ORDER BY m.expire_date ASC LIMIT 5"
    );
    $expiring_list = $expiring_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $expiring_list = [];
}

try {
    $new_reg_stmt = $pdo->query(
        "SELECT member_name, created_at FROM members
         WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND is_deleted=0
         ORDER BY created_at DESC LIMIT 5"
    );
    $new_registrations = $new_reg_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $new_registrations = [];
}

/* Smart alert: inactive active members */
try {
    $inactive_alert_stmt = $pdo->query(
        "SELECT m.member_name, m.expire_date FROM members m
         WHERE m.status='active' AND m.expire_date >= CURDATE() AND m.is_deleted=0
         AND m.id NOT IN (SELECT DISTINCT member_id FROM attendance WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND is_deleted=0)
         ORDER BY m.expire_date ASC LIMIT 5"
    );
    $inactive_alert_list = $inactive_alert_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $inactive_alert_list = [];
}

/* Smart alert: high pending payments */
$high_pending_amount = dbScalar($pdo, "SELECT COALESCE(SUM(final_price),0) FROM payments WHERE payment_status='pending'");

/* ══════════════════════════════════════════════
   TABLE DATA
   ══════════════════════════════════════════════ */
try {
    $rm_sql = "SELECT m.id, m.member_name, m.email, m.join_date,
                      COALESCE(mp.plan_name,'—') AS plan_name, m.expire_date, m.status,
                      COALESCE(s.staff_name,'—') AS trainer_name
               FROM members m LEFT JOIN membership_plans mp ON m.plan_id = mp.id
               LEFT JOIN staff s ON m.trainer_id = s.id WHERE m.is_deleted=0";
    $rm_params = [];
    if ($filter_from) {
        $rm_sql .= " AND DATE(m.created_at) >= ?";
        $rm_params[] = $filter_from;
    }
    if ($filter_to) {
        $rm_sql .= " AND DATE(m.created_at) <= ?";
        $rm_params[] = $filter_to;
    }
    $rm_sql .= " ORDER BY m.created_at DESC LIMIT 6";
    $recent_members_stmt = $pdo->prepare($rm_sql);
    $recent_members_stmt->execute($rm_params);
    $recent_members = $recent_members_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_members = [];
}

try {
    $rp_sql = "SELECT p.id, COALESCE(m.member_name,'—') AS member_name,
                      COALESCE(mp.plan_name,'—') AS plan_name,
                      p.final_price, p.payment_date, p.payment_method, p.payment_status
               FROM payments p LEFT JOIN members m ON p.member_id = m.id
               LEFT JOIN membership_plans mp ON p.membership_plan_id = mp.id WHERE 1=1";
    $rp_params = [];
    if ($filter_from) {
        $rp_sql .= " AND p.payment_date >= ?";
        $rp_params[] = $filter_from;
    }
    if ($filter_to) {
        $rp_sql .= " AND p.payment_date <= ?";
        $rp_params[] = $filter_to;
    }
    $rp_sql .= " ORDER BY p.created_at DESC LIMIT 6";
    $recent_payments_stmt = $pdo->prepare($rp_sql);
    $recent_payments_stmt->execute($rp_params);
    $recent_payments = $recent_payments_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_payments = [];
}

try {
    $trainer_stmt = $pdo->query(
        "SELECT s.id, s.staff_name, COALESCE(s.specialization,'General Training') AS specialization,
                COALESCE(s.status,'Inactive') AS status, COALESCE(s.profile_image,'') AS profile_image,
                COUNT(DISTINCT wp.id) AS wp_cnt, COUNT(DISTINCT dp.id) AS dp_cnt, COUNT(DISTINCT m.id) AS mem_cnt
         FROM staff s LEFT JOIN workout_plans wp ON wp.trainer_id = s.id
         LEFT JOIN diet_plans dp ON dp.trainer_id = s.id
         LEFT JOIN members m ON m.trainer_id = s.id AND m.is_deleted=0
         GROUP BY s.id, s.staff_name, s.specialization, s.status, s.profile_image ORDER BY s.id ASC"
    );
    $trainer_rows = $trainer_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $trainer_rows = [];
}

/* ══════════════════════════════════════════════
   UI HELPERS
   ══════════════════════════════════════════════ */
$displayName   = htmlspecialchars($_SESSION['admin_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$formattedRole = 'Administrator';
$initials = '';
foreach (explode(' ', $displayName) as $n) {
    if ($n !== '') $initials .= strtoupper($n[0]);
}
$initials = substr($initials, 0, 2);

if (!function_exists('rupee')) {
    function rupee(float $v): string
    {
        if ($v >= 100000) return '&#8377;' . number_format($v / 100000, 1) . 'L';
        if ($v >= 1000)   return '&#8377;' . number_format($v / 1000, 1) . 'K';
        return '&#8377;' . number_format($v, 0);
    }
}

$_method_icons = ['cash' => '&#128181;', 'upi' => '&#128241;', 'card' => '&#128179;'];

if (!function_exists('payIcon')) {
    function payIcon(string $method): string
    {
        global $_method_icons;
        return $_method_icons[strtolower(trim($method))] ?? '&#128176;';
    }
}

if (!function_exists('avatarColor')) {
    function avatarColor(string $name): string
    {
        $palette = ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899', '#14b8a6', '#f97316', '#84cc16'];
        return $palette[abs(crc32($name)) % count($palette)];
    }
    function avatarInitials(string $name): string
    {
        $parts = array_filter(explode(' ', trim($name)));
        $ini = '';
        foreach ($parts as $p) $ini .= strtoupper($p[0]);
        return substr($ini, 0, 2);
    }
}

/* ══════════════════════════════════════════════
   KPI CARDS ARRAY — EXACTLY 40
   ══════════════════════════════════════════════ */
$kpi_cards = [
    /* ─── MEMBER INSIGHTS (1–9 existing) ─── */
    /* 1 */
    ['icon' => 'fa-users',             'bg' => 'bg-purple-50',   'text' => 'text-purple-600',  'label' => 'Total Members',          'value' => number_format((int)$total_members)],
    /* 2 */
    ['icon' => 'fa-user-check',        'bg' => 'bg-green-50',    'text' => 'text-green-600',   'label' => 'Active Members',         'value' => number_format((int)$active_members)],
    /* 3 */
    ['icon' => 'fa-ban',               'bg' => 'bg-red-50',      'text' => 'text-red-500',     'label' => 'Blocked Members',        'value' => number_format((int)$blocked_members)],
    /* 4 */
    ['icon' => 'fa-people-group',      'bg' => 'bg-violet-50',   'text' => 'text-violet-500',  'label' => 'Total Trainers',            'value' => number_format((int)$total_trainers)],

    /* 5 */
    ['icon' => 'fa-person-running',    'bg' => 'bg-yellow-50',   'text' => 'text-yellow-600',  'label' => 'Active Trainers',        'value' => number_format((int)$trainers_count)],
    /* 6 */

    ['icon' => 'fa-user-xmark',        'bg' => 'bg-red-50',      'text' => 'text-red-400',     'label' => 'Blocked Trainers',         'value' => number_format((int)$blocked_trainers)],

    /* 7 */
    ['icon' => 'fa-layer-group',       'bg' => 'bg-blue-50',     'text' => 'text-blue-600',    'label' => 'Membership Plans',       'value' => number_format((int)$total_plans)],
    /* 8 */
    ['icon' => 'fa-trophy',            'bg' => 'bg-yellow-50',   'text' => 'text-yellow-600',  'label' => 'Top Plan',               'value' => htmlspecialchars(mb_strimwidth($popular_plan, 0, 14, '…'), ENT_QUOTES, 'UTF-8')],




    /* 9 */
    ['icon' => 'fa-hourglass-half',    'bg' => 'bg-orange-50',   'text' => 'text-orange-600',  'label' => 'Pending Payments',       'value' => number_format((int)$pending_count)],

    /* ─── MEMBER INSIGHTS (new: 10–18) ─── */
    /* 10 */
    ['icon' => 'fa-user-times',        'bg' => 'bg-red-50',      'text' => 'text-red-600',     'label' => 'Expired Memberships (Members)',        'value' => number_format((int)$expired_members)],
    /* 11 */
    ['icon' => 'fa-bell',              'bg' => 'bg-amber-50',    'text' => 'text-amber-600',   'label' => 'Expiring (7 Days)',       'value' => number_format((int)$expiring_7d)],
    /* 12 */
    ['icon' => 'fa-clock',             'bg' => 'bg-yellow-50',   'text' => 'text-yellow-600',  'label' => 'Expiring (30 Days)',      'value' => number_format((int)$expiring_30d)],
    /* 13 */
    ['icon' => 'fa-user-plus',         'bg' => 'bg-sky-50',      'text' => 'text-sky-600',     'label' => 'New This Month',         'value' => number_format((int)$new_this_month)],
    /* 14 */
    ['icon' => 'fa-user-slash',        'bg' => 'bg-slate-50',    'text' => 'text-slate-500',   'label' => 'No Trainer Assigned',    'value' => number_format((int)$no_trainer)],
    /* 15 */
    ['icon' => 'fa-id-card',           'bg' => 'bg-violet-50',   'text' => 'text-violet-600',  'label' => 'Members with Plan',      'value' => number_format((int)$with_plan)],
    /* 16 */
    ['icon' => 'fa-moon',              'bg' => 'bg-gray-100',    'text' => 'text-gray-500',    'label' => 'Payment
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    ',       'value' => number_format((int)$paid_transactions)],
    /* 17 */
    ['icon' => 'fa-mars',              'bg' => 'bg-blue-50',     'text' => 'text-blue-500',    'label' => 'Male Members',           'value' => number_format((int)$male_members)],
    /* 18 */
    ['icon' => 'fa-venus',             'bg' => 'bg-pink-50',     'text' => 'text-pink-500',    'label' => 'Female Members',         'value' => number_format((int)$female_members)],

    /* ─── PAYMENT INSIGHTS (new: 19–24) ─── */
    /* 19 */
    ['icon' => 'fa-percent',           'bg' => 'bg-teal-50',     'text' => 'text-teal-600',    'label' => 'Payment Success Rate',   'value' => $payment_success_rate . '%'],
    /* 20 */
    ['icon' => 'fa-calculator',        'bg' => 'bg-cyan-50',     'text' => 'text-cyan-600',    'label' => 'Avg Transaction',        'value' => rupee((float)$avg_transaction)],
    /* 21 */
    ['icon' => 'fa-tag',               'bg' => 'bg-lime-50',     'text' => 'text-lime-600',    'label' => 'Total Discounts Given',  'value' => rupee((float)$total_discount)],
    /* 22 */
    ['icon' => 'fa-receipt',           'bg' => 'bg-green-50',    'text' => 'text-green-600',   'label' => 'Paid Transactions',      'value' => number_format((int)$total_paid_txns)],
    /* 23 */
    ['icon' => 'fa-money-bill-wave',   'bg' => 'bg-emerald-50',  'text' => 'text-emerald-500', 'label' => 'Cash Payments',          'value' => number_format((int)$cash_payments)],
    /* 24 */
    ['icon' => 'fa-mobile-screen',     'bg' => 'bg-indigo-50',   'text' => 'text-indigo-500',  'label' => 'UPI Payments',           'value' => number_format((int)$upi_payments)],

    /* ─── ATTENDANCE INSIGHTS (new: 25–28) ─── */
    /* 25 */
    // ['icon' => 'fa-clipboard-list',    'bg' => 'bg-purple-50',   'text' => 'text-purple-500',  'label' => 'Total Attendance',       'value' => number_format((int)$total_attendance)],
    /* 26 */
    ['icon' => 'fa-chart-line',        'bg' => 'bg-sky-50',      'text' => 'text-sky-600',     'label' => 'Avg Daily Attendance',   'value' => number_format((float)$avg_daily_att)],
    /* 27 */
    ['icon' => 'fa-door-open',         'bg' => 'bg-green-50',    'text' => 'text-green-500',   'label' => 'Checked-in Today',       'value' => number_format((int)$attended_today)],
    /* 28 */
    ['icon' => 'fa-ghost',             'bg' => 'bg-gray-100',    'text' => 'text-gray-400',    'label' => 'Absent Members',         'value' => number_format((int)$absent_members)],

    /* ─── TRAINER INSIGHTS (new: 29–32) ─── */
    /* 29 */
    ['icon' => 'fa-chart-bar',         'bg' => 'bg-blue-50',     'text' => 'text-blue-600',    'label' => ($filter_from || $filter_to) ? 'Filtered Revenue' : 'Monthly Revenue', 'value' => rupee((float)$monthly_revenue)],
    /* 30 */
    ['icon' => 'fa-indian-rupee-sign', 'bg' => 'bg-emerald-50',  'text' => 'text-emerald-600', 'label' => 'Total Revenue',          'value' => rupee((float)$total_revenue)],
    /* 31 */
    ['icon' => 'fa-scale-balanced',    'bg' => 'bg-amber-50',    'text' => 'text-amber-600',   'label' => 'Avg Members/Trainer',    'value' => number_format((float)$avg_mem_per_trainer)],
    /* 32 */
    ['icon' => 'fa-apple-whole',       'bg' => 'bg-green-50',    'text' => 'text-green-600',   'label' => 'Diet Plans',             'value' => number_format((int)$diet_plans_count)],


    /* 33 */
    ['icon' => 'fa-dumbbell',          'bg' => 'bg-pink-50',     'text' => 'text-pink-600',    'label' => 'Workout Plans',          'value' => number_format((int)$workout_plans)],
    /* 34 */
    ['icon' => 'fa-calendar-day',      'bg' => 'bg-indigo-50',   'text' => 'text-indigo-600',  'label' => ($filter_from || $filter_to) ? 'Attendance (Range)' : "Today's Attendance", 'value' => number_format((int)$today_attendance)],
    /* ─── REVENUE TRENDS (new: 35–37) ─── */
    /* 35 */
    ['icon' => 'fa-bolt',              'bg' => 'bg-orange-50',   'text' => 'text-orange-600',  'label' => 'Revenue This Week',      'value' => rupee((float)$revenue_this_week)],
    /* 36 */
    ['icon' => 'fa-rotate-left',       'bg' => 'bg-slate-50',    'text' => 'text-slate-600',   'label' => 'Revenue Last Month',     'value' => rupee((float)$revenue_last_month)],
    /* 37 */
    ['icon' => 'fa-arrow-trend-up',    'bg' => 'bg-teal-50',     'text' => ($mom_growth >= 0 ? 'text-teal-600' : 'text-red-500'),  'label' => 'MoM Growth',    'value' => $mom_growth_str],
];

$csv_params = http_build_query(array_filter([
    'export_csv' => '1',
    'from_date'  => $filter_from ?? '',
    'to_date'    => $filter_to   ?? '',
]));
$csv_url = '?' . $csv_params;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard &mdash; Gym Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css//admin-dashboard.css">
</head>

<body class="bg-gray-50">

    <div id="toastContainer"
        class="fixed top-5 left-1/2 -translate-x-1/2 w-[90%] sm:w-auto max-w-md z-[99999]
               flex flex-col items-center gap-2 pointer-events-none">
    </div>

    <div class="flex h-screen bg-gray-50">

        <?php include(__DIR__ . "/includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col overflow-hidden">

            <?php include(__DIR__ . "/includes/header.php"); ?>

            <main class="flex-1 overflow-y-auto bg-gray-50">

                <!-- ═══════════════════════════════════
                     SMART ALERTS BANNER
                ═══════════════════════════════════ -->


                <!-- ═══════════════════════════════════
                     DATE RANGE FILTER + CSV EXPORT
                ═══════════════════════════════════ -->
                <div class="px-4 pt-3 pb-0">

                    <form method="GET" action="" class="filter-bar flex items-center justify-between flex-wrap gap-2">

                        <div></div>

                        <div class="flex items-center gap-2 flex-wrap ml-auto">

                            <div class="flex items-center gap-1.5">
                                <label class="text-[11px] font-medium text-gray-500 whitespace-nowrap">From</label>
                                <input type="date" name="from_date"
                                    value="<?= htmlspecialchars($filter_from ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    max="<?= date('Y-m-d') ?>">
                            </div>

                            <div class="flex items-center gap-1.5">
                                <label class="text-[11px] font-medium text-gray-500 whitespace-nowrap">To</label>
                                <input type="date" name="to_date"
                                    value="<?= htmlspecialchars($filter_to ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    max="<?= date('Y-m-d') ?>">
                            </div>

                            <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-500 hover:bg-purple-600
                                       text-white rounded-md text-[11px] font-semibold transition-colors shadow-sm">
                                <i class="fas fa-filter text-[10px]"></i> Apply
                            </button>

                            <?php if ($filter_from || $filter_to): ?>
                                <a href="?"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200
                                           text-gray-600 rounded-md text-[11px] font-semibold transition-colors">
                                    <i class="fas fa-times text-[10px]"></i> Clear
                                </a>
                            <?php endif; ?>

                            <a href="<?= $csv_url ?>"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700
                                       text-white rounded-md text-[11px] font-semibold transition-colors shadow-sm">
                                <i class="fas fa-download text-[10px]"></i> Export CSV
                            </a>

                            <button id="viewMoreBtn"
                                type="button"
                                onclick="toggleKpiCards()"
                                class="vm-btn inline-flex items-center gap-1.5 px-3 py-1.5
                                       bg-white border border-purple-200 text-purple-600
                                       rounded-md text-[11px] font-semibold
                                       focus:outline-none focus:ring-2 focus:ring-purple-300 focus:ring-offset-1">
                                <i class="fas fa-chevron-down text-[10px]" id="viewMoreIcon"></i>
                                <span id="viewMoreLabel">View More</span>
                            </button>

                        </div>

                    </form>

                    <?php if ($filter_from || $filter_to): ?>
                        <p class="text-[10px] text-purple-600 mt-1 font-medium text-right">
                            <i class="fas fa-info-circle text-[9px]"></i>
                            Showing data
                            <?= $filter_from ? 'from <strong>' . htmlspecialchars($filter_from, ENT_QUOTES, 'UTF-8') . '</strong>' : '' ?>
                            <?= $filter_to   ? ' to <strong>'  . htmlspecialchars($filter_to,   ENT_QUOTES, 'UTF-8') . '</strong>' : '' ?>
                        </p>
                    <?php endif; ?>

                </div>

                <!-- ═══════════════════════════════════
                     KPI CARDS — EXACTLY 40
                ═══════════════════════════════════ -->

                <div class="px-4 pt-2 pb-1">

                    <!-- KPI GRID -->
                    <div id="kpiCardsWrapper"
                        class="grid grid-cols-8 gap-2">

                        <?php foreach ($kpi_cards as $idx => $card): ?>
                            <div class="kpi-card <?= $idx >= 8 ? 'hidden-card' : '' ?>
                        bg-white border border-gray-200 rounded-lg
                        py-2 px-2 flex items-center gap-2
                        w-full  select-none"
                                data-card-index="<?= $idx ?>">

                                <!-- ICON -->
                                <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center
                            rounded-md <?= $card['bg'] ?> <?= $card['text'] ?>">
                                    <i class="fas <?= $card['icon'] ?> text-[12px]"></i>
                                </div>

                                <!-- TEXT -->
                                <div class="flex flex-col min-w-0 w-full">

                                    <!-- LABEL -->
                                    <div class="relative group">
                                        <p class="kpi-label font-medium leading-tight text-[14px] lg:text-[14px] truncate ">
                                            <?= htmlspecialchars($card['label']) ?>
                                        </p>

                                        <!-- TOOLTIP -->
                                        <div class="absolute left-0 -top-6 hidden group-hover:block 
                    bg-gray-900 text-white text-[10px] px-2 py-1 rounded 
                    whitespace-nowrap z-20 shadow-md">
                                            <?= htmlspecialchars($card['label']) ?>
                                        </div>
                                    </div>

                                    <!-- VALUE -->
                                    <h3 class="font-semibold leading-snug truncate text-[12px] lg:text-[13px] cursor-default">
                                        <?= $card['value'] ?>
                                    </h3>

                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>

                    <!-- KPI COUNT -->
                    <p class="text-[9.5px] text-gray-400 mt-1.5 text-right font-medium">
                        <span id="visibleCount">8</span> / <?= count($kpi_cards) ?> metrics shown
                    </p>

                </div>

                <!-- ═══════════════════════════════════
                     GYM OVERVIEW + FINANCIAL OVERVIEW
                ═══════════════════════════════════ -->
                <!-- <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 px-4 pt-2">

                    <div class="section-card p-3">
                        <p class="text-[11px] font-semibold text-gray-700 mb-2.5">Gym Overview</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            <?php
                            $overview_items = [
                                ['icon' => 'fa-user-check',     'label' => 'Active Members',   'value' => number_format((int)$active_members)],
                                ['icon' => 'fa-calendar-day',   'label' => ($filter_from || $filter_to) ? 'Attendance (range)' : "Today's Attendance", 'value' => number_format((int)$today_attendance)],
                                ['icon' => 'fa-dumbbell',       'label' => 'Workout Plans',    'value' => number_format((int)$workout_plans)],
                                ['icon' => 'fa-person-running', 'label' => 'Trainers',         'value' => number_format((int)$trainers_count)],
                                ['icon' => 'fa-user-times',     'label' => 'Expired Members',  'value' => number_format((int)$expired_members)],
                                ['icon' => 'fa-user-plus', 'label' => 'New Members', 'value' => (int)$new_members],
                            ];
                            foreach ($overview_items as $oi):
                            ?>
                                <div class="bg-gray-50 hover:bg-white border border-gray-100 hover:border-indigo-100
                                            transition-all duration-150 p-2.5 rounded-lg flex items-center gap-2">
                                    <div class="w-7 h-7 flex items-center justify-center
                                                bg-gradient-to-br from-purple-600 to-indigo-700
                                                text-white rounded-md flex-shrink-0">
                                        <i class="fas <?= $oi['icon'] ?> text-[11px]"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] leading-tight"><?= $oi['label'] ?></p>
                                        <h3 class="text-[13px] font-semibold"><?= $oi['value'] ?></h3>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="section-card p-3">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-[12px] font-semibold text-gray-700">Financial Overview</p>
                            <span class="text-[10px] text-gray-400">
                                <?= ($filter_from || $filter_to) ? htmlspecialchars(($filter_from ?? '…') . ' → ' . ($filter_to ?? '…'), ENT_QUOTES, 'UTF-8') : date('M Y') ?>
                            </span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-7 h-7 flex items-center justify-center bg-green-100 text-green-600 rounded-md">
                                    <i class="fas fa-chart-line text-[11px]"></i>
                                </div>
                                <div>
                                    <p class="text-[10px]"><?= ($filter_from || $filter_to) ? 'Filtered' : 'Monthly' ?></p>
                                    <p class="text-[12px] font-semibold text-gray-800"><?= rupee((float)$monthly_revenue) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-7 h-7 flex items-center justify-center bg-green-100 text-green-600 rounded-md">
                                    <i class="fas fa-wallet text-[11px]"></i>
                                </div>
                                <div>
                                    <p class="text-[10px]">Total</p>
                                    <p class="text-[12px] font-semibold text-gray-800"><?= rupee((float)$total_revenue) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-7 h-7 flex items-center justify-center bg-teal-100 text-teal-600 rounded-md">
                                    <i class="fas fa-arrow-trend-up text-[11px]"></i>
                                </div>
                                <div>
                                    <p class="text-[10px]">MoM Growth</p>
                                    <p class="text-[12px] font-semibold <?= $mom_growth >= 0 ? 'text-teal-600' : 'text-red-500' ?>"><?= $mom_growth_str ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-7 h-7 flex items-center justify-center bg-red-100 text-red-500 rounded-md">
                                    <i class="fas fa-clock text-[11px]"></i>
                                </div>
                                <div>
                                    <p class="text-[10px]">Pending</p>
                                    <p class="text-[12px] font-semibold text-gray-800"><?= (int)$pending_count ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-7 h-7 flex items-center justify-center bg-amber-100 text-amber-600 rounded-md">
                                    <i class="fas fa-tag text-[11px]"></i>
                                </div>
                                <div>
                                    <p class="text-[10px]">Discounts</p>
                                    <p class="text-[12px] font-semibold text-gray-800"><?= rupee((float)$total_discount) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-7 h-7 flex items-center justify-center bg-blue-100 text-blue-500 rounded-md">
                                    <i class="fas fa-percent text-[11px]"></i>
                                </div>
                                <div>
                                    <p class="text-[10px]">Success Rate</p>
                                    <p class="text-[12px] font-semibold text-gray-800"><?= $payment_success_rate ?>%</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> -->

                <!-- ═══════════════════════════════════
                     SMART ALERT DETAILS (collapsible)
                ═══════════════════════════════════ -->


                <!-- ═══════════════════════════════════
                     RECENT MEMBERS + RECENT PAYMENTS
                ═══════════════════════════════════ -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 px-4 pt-3">

                    <div class="section-card overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-2.5 border-b border-gray-100">
                            <div>
                                <h4 class="text-[14px] font-semibold text-gray-800">Recent Members</h4>
                                <p class="text-[10px] text-gray-400">Latest registered</p>
                            </div>
                            <a href="<?= BASE_URL ?>admin/pages/members/manage-members.php"
                                class="text-purple-600 hover:text-purple-700 text-[11px] flex items-center gap-1">
                                View all <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full dash-table">
                                <thead>
                                    <tr class="bg-purple-600 text-white">
                                        <th class="px-3 py-2 text-left">ID</th>
                                        <th class="px-3 py-2 text-left">Member</th>
                                        <th class="px-3 py-2 text-left">Plan</th>
                                        <th class="px-3 py-2 text-left">Joined</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <?php if (empty($recent_members)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-gray-400 ">No members found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recent_members as $m): ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-3 py-2 text-[14px]"><?= htmlspecialchars((string)($m['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="px-3 py-2 text-[14px]"><?= htmlspecialchars($m['member_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="px-3 py-2 text-[14px]"><?= htmlspecialchars($m['plan_name'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="px-3 py-2 text-[14px]"><?= !empty($m['join_date']) ? date('d M', strtotime($m['join_date'])) : '—' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="section-card overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-2.5 border-b border-gray-100">
                            <div>
                                <h4 class="text-[14px] font-semibold text-gray-800">Recent Payments</h4>
                                <p class="text-[10px] text-gray-400">Latest transactions</p>
                            </div>
                            <a href="<?= BASE_URL ?>admin/pages/payments/payment-history.php"
                                class="text-purple-600 hover:text-purple-700 text-[11px] flex items-center gap-1">
                                View all <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full dash-table">
                                <thead>
                                    <tr class="bg-purple-600 text-white">
                                        <th class="px-3 py-2 text-left">ID</th>
                                        <th class="px-3 py-2 text-left">Member</th>
                                        <th class="px-3 py-2 text-left">Plan</th>
                                        <th class="px-3 py-2 text-left">Amount</th>
                                        <th class="px-3 py-2 text-left">Method</th>
                                        <th class="px-3 py-2 text-left">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <?php if (empty($recent_payments)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-gray-400 text-[11px]">No payments found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recent_payments as $p): ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-3 py-2 text-[14px]"><?= htmlspecialchars((string)($p['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="px-3 py-2 text-[14px]"><?= htmlspecialchars($p['member_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="px-3 py-2 text-[14px]"><?= htmlspecialchars($p['plan_name'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="px-3 py-2 text-[14px]">&#8377;<?= number_format((float)($p['final_price'] ?? 0)) ?></td>
                                                <td class="px-3 py-2 text-[14px]">
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-600">
                                                        <?= payIcon($p['payment_method'] ?? '') ?>
                                                        <?= htmlspecialchars(ucfirst($p['payment_method'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </td>
                                                <td class="px-3 py-2">
                                                    <?php if (($p['payment_status'] ?? '') === 'paid'): ?>
                                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-600">
                                                            <span class="w-1 h-1 rounded-full bg-emerald-500 inline-block"></span>Paid
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-yellow-50 text-yellow-600">
                                                            <span class="w-1 h-1 rounded-full bg-yellow-500 inline-block"></span>Pending
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- ═══════════════════════════════════
                     TRAINER ACTIVITY
                ═══════════════════════════════════ -->
                <div class="px-4 pt-3 pb-4">
                    <div class="flex items-center justify-between mb-2.5">
                        <p class="text-[11px] font-semibold text-gray-700">Trainer Activity</p>
                        <?php if (count($trainer_rows) > 6): ?>
                            <button id="trainerMoreBtn"
                                onclick="toggleTrainers()"
                                class="vm-btn inline-flex items-center gap-1.5 px-3 py-1.5
                                       bg-white border border-purple-200 text-purple-600
                                       rounded-md text-[11px] font-semibold
                                       focus:outline-none focus:ring-2 focus:ring-purple-300 focus:ring-offset-1">
                                <i class="fas fa-chevron-down text-[10px]" id="trainerMoreIcon"></i>
                                <span id="trainerMoreLabel">View More</span>
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($trainer_rows)): ?>
                        <div class="text-center py-6 text-gray-400 text-[11px]">No trainers found</div>
                    <?php else: ?>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3" id="trainerGrid">
                            <?php foreach ($trainer_rows as $ti => $t):
                                $avatarBg  = avatarColor($t['staff_name'] ?? '');
                                $avatarIni = avatarInitials($t['staff_name'] ?? '?');
                                $isActive  = strtolower(trim($t['status'])) === 'active';
                                $hasImage  = !empty($t['profile_image']);
                                $imgSrc    = ASSETS_URL . 'uploads/staff/trainers/' . htmlspecialchars($t['profile_image'], ENT_QUOTES, 'UTF-8');
                                $specFull  = htmlspecialchars($t['specialization'], ENT_QUOTES, 'UTF-8');
                            ?>
                                <div class="trainer-card<?= $ti >= 6 ? ' trainer-hidden' : '' ?>
                                            bg-white border border-gray-200 rounded-lg p-3
                                            flex items-start gap-1 cursor-pointer"
                                    data-trainer-index="<?= $ti ?>">

                                    <?php if ($hasImage): ?>
                                        <img src="<?= $imgSrc ?>"
                                            alt="<?= htmlspecialchars($t['staff_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            class="trainer-avatar-img shadow-sm"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="w-9 h-9 rounded-full flex-shrink-0 items-center justify-center
                                                    text-white text-[12px] font-semibold shadow-sm"
                                            style="background:<?= $avatarBg ?>;display:none;">
                                            <?= $avatarIni ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="w-9 h-9 rounded-full flex-shrink-0 flex items-center justify-center
                                                    text-white text-[12px] font-semibold shadow-sm"
                                            style="background:<?= $avatarBg ?>">
                                            <?= $avatarIni ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start gap-1 overflow-visible">
                                            <div class="relative group flex-1 min-w-0 truncate-tooltip">
                                                <p class="text-[12px] font-semibold text-gray-800 truncate">
                                                    <?= htmlspecialchars($t['staff_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                </p>
                                                <span class="tooltip-text"><?= htmlspecialchars($t['staff_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                            <?php if ($isActive): ?>
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-semibold bg-emerald-50 text-emerald-600 flex-shrink-0">
                                                    <span class="w-1 h-1 rounded-full bg-emerald-500 inline-block"></span>Active
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-semibold bg-red-50 text-red-500 flex-shrink-0">
                                                    <span class="w-1 h-1 rounded-full bg-red-500 inline-block"></span>Inactive
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="truncate-tooltip mb-2">
                                            <p class="text-[10px] truncate"><?= $specFull ?></p>
                                            <span class="tooltip-text"><?= $specFull ?></span>
                                        </div>

                                        <div class="flex items-center gap-3 border-t border-gray-100 pt-1.5">
                                            <span class="flex items-center gap-1 text-[10px] text-gray-500" title="Members">
                                                <i class="fas fa-users text-[9px] text-purple-400"></i>
                                                <span class="font-medium text-gray-700"><?= (int)$t['mem_cnt'] ?></span>
                                            </span>
                                            <span class="flex items-center gap-1 text-[10px] text-gray-500" title="Workout Plans">
                                                <i class="fas fa-dumbbell text-[9px] text-blue-400"></i>
                                                <span class="font-medium text-gray-700"><?= (int)$t['wp_cnt'] ?></span>
                                            </span>
                                            <span class="flex items-center gap-1 text-[10px] text-gray-500" title="Diet Plans">
                                                <i class="fas fa-apple-alt text-[9px] text-green-400"></i>
                                                <span class="font-medium text-gray-700"><?= (int)$t['dp_cnt'] ?></span>
                                            </span>
                                        </div>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="h-4"></div>

            </main>
        </div>
    </div>

    <!-- ═══════════════════════════════════
         KPI CARDS — VIEW MORE / LESS
    ═══════════════════════════════════ -->

    <script src="<?= ASSETS_URL ?>js/admin/admin.js"></script>
    <script src="<?= ASSETS_URL ?>js/global.js"></script>
</body>

</html>