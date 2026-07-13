<?php
session_start(); // Start session to access temp member data
$temp_member = $_SESSION['temp_member'] ?? [];
header("Content-Type: application/json");

require_once("../../../config/database.php");
require_once("../../../config/app.php");
require_once("../../../helpers/notification-helper.php");

date_default_timezone_set('Asia/Kolkata');

require_once("../../../vendor/autoload.php");

use Dompdf\Dompdf;

try {
    // Get payment form data
    $member_id        = $_POST['member_id'] ?? null;
    $plan_id          = $_POST['membership_plan_id'];
    $amount           = $_POST['amount'];
    $discount         = $_POST['discount'] ?? 0;
    $final_price      = $_POST['final_price'];
    $payment_date     = $_POST['payment_date'];
    $payment_method   = $_POST['payment_method'];
    $month_due_date   = $_POST['month_due_date'];
    $payment_time_raw = $_POST['payment_time'] ?? date("H:i");
    $payment_status = $_POST['payment_status'] ?? 'paid'; //  DEFAULT

    $payment_type = $_POST['payment_type'] ?? 'full';

    // If EMI, override status
    if ($payment_type === 'emi') {
        $payment_status = 'partial';
    }



    // Extra service IDs (optional)
    $service_ids_raw = $_POST['service_ids'] ?? [];
    $service_ids_raw = array_filter(array_map('intval', $service_ids_raw));

    /* ===============================================================
       NEW FLOW: Check if this is a new member (from temp session)
       If member_id is empty, create member from session data
    =============================================================== */

    $is_new_member = empty($member_id);

    if ($is_new_member && isset($_SESSION['temp_member'])) {
        // Create member from session data
        $temp_member = $_SESSION['temp_member'];
        !empty($temp_services) ? implode(',', $temp_services) : null;

        // Handle photo if exists





        $photo_filename = null;

        if (!empty($temp_member['member_photo'])) {

            $temp_path = $temp_member['member_photo'];
            $final_dir = UPLOAD_PATH . "members/";

            if (!file_exists($final_dir)) {
                mkdir($final_dir, 0777, true);
            }

            $photo_filename = basename($temp_path);
            $final_path = $final_dir . $photo_filename;

            if (!empty($temp_path) && file_exists($temp_path)) {

                if (!is_dir($final_dir)) {
                    mkdir($final_dir, 0777, true);
                }

                if (!rename($temp_path, $final_path)) {
                    throw new Exception("Failed to move image");
                }
            } else {
                throw new Exception("Temp image not found");
            }
        }

        // Insert member into database
        $insertMember = $pdo->prepare("
   INSERT INTO members 
(member_name, phone, email, address, age, gender,
 emergency_contact, emergency_relation,
 join_date, expire_date, membership, plan_id, trainer_id,
 profile_photo, service_ids,
 status, password, process_step, created_at)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
        $initial_status = ($payment_status === 'paid') ? 'active' : 'blocked';
        $process_step = ($payment_status === 'paid') ? 3 : 2;
        $stmt = $pdo->prepare("SELECT plan_name FROM membership_plans WHERE id = ?");
        $stmt->execute([$temp_member['plan_id']]);
        $plan = $stmt->fetch();
        $temp_services = $_SESSION['temp_services'] ?? [];

        $membership_name = $plan['plan_name'] ?? null;
        $insertMember->execute([
            $temp_member['member_name'],        // member_name
            $temp_member['member_phone'],       // phone
            $temp_member['member_email'] ?? null,
            $temp_member['member_address'] ?? null,
            $temp_member['age'] ?? null,
            $temp_member['member_gender'] ?? null,

            $temp_member['emergency_contact'] ?? null,
            $temp_member['emergency_relation'] ?? null,

            $temp_member['join_date'] ?? date('Y-m-d'),
            $temp_member['expire_date'] ?? null,

            $membership_name,                  // membership (correct place)
            $temp_member['plan_id'],          // plan_id
            $temp_member['trainer_id'] ?? null,

            $photo_filename,
            !empty($temp_services) ? implode(',', $temp_services) : null,
            $initial_status,
            password_hash($temp_member['member_phone'], PASSWORD_DEFAULT),
            $process_step,
            $temp_member['created_at']
        ]);
        // Get the new member ID
        $member_id = $pdo->lastInsertId();

        // Update service_ids for this member (if any services selected)


        // Clear session data after successful member creation
        unset($_SESSION['temp_member']);
        unset($_SESSION['temp_services']);
    } elseif (empty($member_id)) {
        throw new Exception("No member data found. Please add member first.");
    }

    /* ===============================================================
       EXISTING LOGIC: Check for existing pending payment
    =============================================================== */
    $checkStmt = $pdo->prepare("
        SELECT id FROM payments
      WHERE member_id = ? 
AND (payment_status = 'pending' OR payment_status = 'partial')
        ORDER BY id DESC
        LIMIT 1
    ");
    $checkStmt->execute([$member_id]);
    $existingPayment = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($existingPayment) {
        // UPDATE existing pending record
        $payment_id = $existingPayment['id'];

        $updateStmt = $pdo->prepare("
            UPDATE payments SET
                membership_plan_id = ?,
                amount             = ?,
                discount           = ?,
                final_price        = ?,
                payment_date       = ?,
                payment_method     = ?,
                payment_status     = ?,
                month_due_date     = ?
            WHERE id = ? AND member_id = ?
        ");
        $updateStmt->execute([
            $plan_id,
            $amount,
            $discount,
            $final_price,
            $payment_date,
            $payment_method,
            $payment_status,
            $month_due_date,
            $payment_id,
            $member_id
        ]);
    } else {
        // INSERT new payment record
        $insertStmt = $pdo->prepare("
            INSERT INTO payments
            (member_id, membership_plan_id, amount, discount, final_price,
             payment_date, payment_method, payment_status, month_due_date)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insertStmt->execute([
            $member_id,
            $plan_id,
            $amount,
            $discount,
            $final_price,
            $payment_date,
            $payment_method,
            $payment_status,
            $month_due_date
        ]);
        $payment_id = $pdo->lastInsertId();
    }
    /* ================= EMI INSTALLMENTS SAVE ================= */

    if (isset($_POST['payment_type']) && $_POST['payment_type'] === 'emi') {
        $installments = (int)($_POST['installments'] ?? 0);
        $dates        = $_POST['installment_dates']   ?? [];
        $amounts      = $_POST['installment_amounts'] ?? [];

        foreach ($dates as $d) {
            if (empty($d)) {
                throw new Exception("All installment dates are required");
            }
        }

        //  CHECK: already exists or not
        $check = $pdo->prepare("
        SELECT COUNT(*) FROM payment_installments 
        WHERE payment_id = ?
    ");
        $check->execute([$payment_id]);
        $exists = $check->fetchColumn();

        //  ONLY FIRST TIME INSERT
        if ($exists == 0) {

            for ($i = 0; $i < count($dates); $i++) {

                if (empty($dates[$i]) || empty($amounts[$i])) continue;

                $status    = ($i === 0) ? 'paid' : 'pending';
                $paid_date = ($i === 0) ? $payment_date : null;

                $pdo->prepare("
                INSERT INTO payment_installments
                (payment_id, installment_no, amount, due_date, status, paid_date)
                VALUES (?, ?, ?, ?, ?, ?)
            ")->execute([
                    $payment_id,
                    $i + 1,
                    $amounts[$i],
                    $dates[$i],
                    $status,
                    $paid_date
                ]);
            }
        }

        //  update payment table
        $pdo->prepare("
        UPDATE payments 
        SET payment_type = 'emi',
            total_installments = ?
        WHERE id = ?
    ")->execute([
            $installments,
            $payment_id
        ]);
    }


    if (!empty($_POST['emi_ids'])) {

        $ids = array_filter(explode(',', $_POST['emi_ids']));

        if (!empty($ids)) {

            foreach ($ids as $id) {

                $pdo->prepare("
                UPDATE payment_installments 
                SET status = 'paid',
                    paid_date = NOW()
                WHERE id = ?
            ")->execute([$id]);
            }

            // ONLY after update, update count

        }
        $stmt = $pdo->prepare("
    SELECT total_installments, paid_installments 
    FROM payments 
    WHERE id = ?
");
        $stmt->execute([$payment_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $total = $row['total_installments'] ?? 0;
            $paid  = $row['paid_installments'] ?? 0;

            if ($total > 0 && $total == $paid) {
                $payment_status = 'paid';
                // UPDATE STATUS TO PAID
                $pdo->prepare("
            UPDATE payments 
            SET payment_status = 'paid'
            WHERE id = ?
        ")->execute([$payment_id]);
            }
        }
    }
    $pdo->prepare("
    UPDATE payments 
    SET paid_installments = (
        SELECT COUNT(*) FROM payment_installments 
        WHERE payment_id = ? AND status = 'paid'
    )
    WHERE id = ?
")->execute([$payment_id, $payment_id]);
    /* ── UPDATE process_step ── */
    $pdo->prepare("UPDATE members SET process_step = 3 WHERE id = ?")
        ->execute([$member_id]);

    /* ── UPDATE member status based on payment_status ── */

    /* ── UPDATE service_ids on member if any ── */
    if (!empty($service_ids_raw)) {
        $pdo->prepare("UPDATE members SET service_ids = ? WHERE id = ?")
            ->execute([!empty($service_ids_raw) ? implode(',', $service_ids_raw) : null, $member_id]);
    }
    /*================ MEMBER + PLAN ================= */
    /* ================= MEMBER + PLAN ================= */
    $stmt2 = $pdo->prepare("
    SELECT m.member_name, p.plan_name, p.duration_days
    FROM members m
    LEFT JOIN membership_plans p ON p.id = ?
    WHERE m.id = ?
");
    $stmt2->execute([$plan_id, $member_id]);
    $data = $stmt2->fetch(PDO::FETCH_ASSOC);

    $member_name = $data['member_name'] ?? 'Member';
    $plan_name   = $data['plan_name']   ?? 'Plan';

    /*  FIX: calculate expire date FIRST */
    $duration = $data['duration_days'] ?? 30;

    $stmt = $pdo->prepare("SELECT expire_date FROM members WHERE id = ?");
    $stmt->execute([$member_id]);
    $current_expire = $stmt->fetchColumn();

    $base_date = (strtotime($current_expire) > time())
        ? $current_expire
        : $payment_date;

    $new_expire_date = date('Y-m-d', strtotime($base_date . " +$duration days"));

    /*  THEN update */
    /* UPDATE expire + plan */
    $pdo->prepare("
    UPDATE members 
    SET expire_date = ?, plan_id = ?
    WHERE id = ?
")->execute([
        $new_expire_date,
        $plan_id,
        $member_id
    ]);

    /* STATUS UPDATE */
    $status = (strtotime($new_expire_date) >= time())
        ? 'active'
        : 'expired';

    $pdo->prepare("UPDATE members SET status = ? WHERE id = ?")
        ->execute([$status, $member_id]);



    $member_name = $data['member_name'] ?? 'Member';
    $plan_name   = $data['plan_name']   ?? 'Plan';

    /* Format payment time nicely */
    $payment_time = date("h:i A", strtotime($payment_time_raw));

    /* ================= EXTRA SERVICES ================= */
    $services_html  = "";
    $services_total = 0;

    if (!empty($service_ids_raw)) {
        $placeholders = implode(',', array_fill(0, count($service_ids_raw), '?'));
        $svcStmt = $pdo->prepare("SELECT plan_name, price FROM service_plans WHERE id IN ($placeholders)");
        $svcStmt->execute($service_ids_raw);
        $svcRows = $svcStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($svcRows as $svc) {
            $services_total += $svc['price'];
            $services_html .= "
            <tr>
                <td>{$svc['plan_name']} <span style='font-size:10px;color:#888;'>(Add-on Service)</span></td>
                <td class='right'>₹" . number_format($svc['price'], 2) . "</td>
            </tr>";
        }
    }

    /* ================= GYM SETTINGS ================= */
    $gym = $pdo->query("SELECT * FROM gym_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);

    $gym_name      = $gym['gym_name']    ?? 'FitCore Gym';
    $gym_email     = $gym['gym_email']   ?? '';
    $gym_phone     = $gym['gym_phone']   ?? '';
    $gym_address   = $gym['gym_address'] ?? '';
    $gym_logo_file = $gym['gym_logo']    ?? '';

    /* ── LOGO as base64 ── */
    $logo_html = "";
    if ($gym_logo_file && file_exists("../../../uploads/" . $gym_logo_file)) {
        $logo_data = base64_encode(file_get_contents("../../../uploads/" . $gym_logo_file));
        $logo_b64  = 'data:image/png;base64,' . $logo_data;
        $logo_html = "<img src='$logo_b64' height='45' style='display:block;margin-bottom:4px;'>";
    }

    /* ── Status badge ── */
    if ($payment_status === 'paid') {
        $status_badge = "<span class='badge badge-paid'>✓ PAID</span>";
    } else {
        $status_badge = "<span class='badge badge-pending'>⏳ PENDING</span>";
    }
    // ================= EMI DETAILS =================
    $emiRows = [];

    if ($payment_type === 'emi') {

        $stmt = $pdo->prepare("
        SELECT installment_no, due_date, amount, status, paid_date
        FROM payment_installments
        WHERE payment_id = ?
        ORDER BY installment_no ASC
    ");
        $stmt->execute([$payment_id]);
        $emiRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    $emi_total = 0;
    $emi_paid = 0;
    $emi_pending = 0;



    $emi_table_html = '';

    if (!empty($emiRows)) {

        $emi_table_html .= "
    <table class='items' style='margin-top:12px;'>
        <tr>
            <th>#</th>
            <th>Due Date</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Paid Date</th>
        </tr>";

        foreach ($emiRows as $emi) {

            $statusBadge = $emi['status'] === 'paid'
                ? "<span class='badge badge-paid'>Paid</span>"
                : "<span class='badge badge-pending'>Pending</span>";

            $emi_table_html .= "
        <tr>
            <td>{$emi['installment_no']}</td>
            <td>" . date('d-m-Y', strtotime($emi['due_date'])) . "</td>
            <td>₹" . number_format($emi['amount'], 2) . "</td>
            <td>{$statusBadge}</td>
            <td>" . ($emi['paid_date'] ? date('d-m-Y', strtotime($emi['paid_date'])) : '-') . "</td>
        </tr>";
        }

        $emi_table_html .= "</table>";
    }
    if ($payment_type === 'emi' && !empty($emiRows)) {

        $emi_total = count($emiRows);

        $emi_paid = 0;

        foreach ($emiRows as $emi) {
            if ($emi['status'] === 'paid') {
                $emi_paid++;
            }
        }

        $emi_pending = $emi_total - $emi_paid;
    }
    /* ================= INVOICE HTML ================= */

    $html = "
    <style>
        body  { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin:0; padding:0; }
        .wrap { padding: 28px 32px; }
        
        .hdr        { width:100%; }
        .hdr-left   { vertical-align: top; }
        .hdr-right  { text-align: right; vertical-align: top; }
        .inv-title  { font-size: 26px; font-weight: bold; color: #6b21a8; letter-spacing:2px; }
        .gym-name   { font-size: 15px; font-weight: bold; color: #1e1b4b; margin-bottom:3px; }
        .gym-sub    { font-size: 10px; color: #666; line-height:1.6; }
        
        .hr         { border:none; border-top: 2px solid #ede9fe; margin: 14px 0; }
        
        .info-table { width:100%; margin-top:12px; }
        .info-left  { vertical-align:top; font-size:12px; }
        .info-right { text-align:right; vertical-align:top; font-size:12px; }
        .lbl        { color:#888; font-size:10px; text-transform:uppercase; letter-spacing:.05em; }
        
        .items      { width:100%; border-collapse:collapse; margin-top:16px; }
        .items th   { background:#f5f3ff; color:#5b21b6; font-size:11px; text-transform:uppercase;
                      letter-spacing:.05em; padding:8px 10px; border-bottom:2px solid #ede9fe; text-align:left; }
        .items td   { padding:8px 10px; border-bottom:1px solid #f1f5f9; }
        .items .right { text-align:right; }
        
        .summary    { width:240px; float:right; margin-top:10px; border-collapse:collapse; }
        .summary td { padding:5px 10px; font-size:12px; }
        .summary .s-lbl  { color:#666; }
        .summary .s-val  { text-align:right; }
        .summary .s-disc { color:#ef4444; }
        .summary .s-total{ font-size:14px; font-weight:bold; color:#5b21b6; border-top:2px solid #ede9fe; }
        
        .dur-box    { background:#f5f3ff; border:1px solid #ede9fe; border-radius:6px;
                      padding:10px 14px; margin-top:20px; font-size:11px; color:#555; }
        .dur-box strong { color:#1e1b4b; }
        
        .terms      { margin-top:20px; font-size:11px; color:#666; }
        .terms ul   { margin:6px 0 0 0; padding-left:16px; line-height:1.8; }
        
        .footer     { margin-top:30px; text-align:center; font-size:11px; color:#9ca3af;
                      border-top:1px solid #f1f5f9; padding-top:12px; }
        .footer strong { color:#6b21a8; }
        
        .badge         { display:inline-block; padding:2px 8px; border-radius:20px; font-size:10px; font-weight:bold; }
        .badge-paid    { background:#d1fae5; color:#065f46; }
        .badge-pending { background:#fef3c7; color:#92400e; }
    </style>
    
    <div class='wrap'>
        
        <table class='hdr'>
            <tr>
                <td class='hdr-left'>
                    {$logo_html}
                    <div class='gym-name'>{$gym_name}</div>
                    <div class='gym-sub'>
                        {$gym_address}<br>
                        📞 {$gym_phone} &nbsp;|&nbsp; ✉️ {$gym_email}
                    </div>
                </td>
                <td class='hdr-right'>
                    <div class='inv-title'>INVOICE</div>
                    <div style='font-size:11px;color:#888;margin-top:4px;'># INV-{$payment_id}</div>
                    <div style='margin-top:6px;'>{$status_badge}</div>
                </td>
            </tr>
        </table>
        
        <hr class='hr'>
        
        <table class='info-table'>
            <tr>
                <td class='info-left'>
                    <div class='lbl'>Billed To</div>
                    <div style='font-weight:bold;font-size:13px;margin-top:3px;'>{$member_name}</div>
                    <div style='color:#888;font-size:11px;'>Member ID: #{$member_id}</div>
                </td>
                <td class='info-right'>
                    <div class='lbl'>Payment Details</div>
                    <div style='margin-top:3px;'>
                        <strong>Date:</strong> {$payment_date}<br>
                        <strong>Time:</strong> {$payment_time}<br>
                        <strong>Method:</strong> " . ucfirst($payment_method) . "<br>
                        <strong>Status:</strong> " . ucfirst($payment_status) . "<br>
                        <strong>Next Due:</strong> {$month_due_date}
                    </div>
                </td>
            </tr>
        </table>
        
        <table class='items'>
            <tr>
                <th>Description</th>
                <th class='right'>Amount</th>
            </tr>
            <tr>
                <td><strong>{$plan_name}</strong> <span style='font-size:10px;color:#888;'>(Membership Plan)</span></td>
                <td class='right'>₹" . number_format((float)$amount, 2) . "</td>
            </tr>
            {$services_html}
        </table>
        
        <table class='summary'>
            <tr>
                <td class='s-lbl'>Plan Amount</td>
                <td class='s-val'>₹" . number_format((float)$amount, 2) . "</td>
            </tr>";

    if (!empty($service_ids_raw)) {
        $html .= "
            <tr>
                <td class='s-lbl'>Services Total</td>
                <td class='s-val'>₹" . number_format($services_total, 2) . "</td>
            </tr>";
    }

    $html .= "
            <tr>
                <td class='s-lbl s-disc'>Discount</td>
                <td class='s-val s-disc'>− ₹" . number_format((float)$discount, 2) . "</td>
            </tr>
            <tr class='s-total'>
                <td><strong>Total " . ($payment_status === 'paid' ? 'Paid' : 'Due') . "</strong></td>
                <td class='s-val'><strong>₹" . number_format((float)$final_price, 2) . "</strong></td>
            </tr>
        </table>
        
        <div style='clear:both;'></div>
        " . ($payment_type === 'emi' ? "
<div style='margin-top:15px;padding:10px 14px;border:1px solid #ede9fe;border-radius:6px;background:#f8fafc;'>
    
    <div style='font-weight:bold;color:#5b21b6;margin-bottom:6px;'>
        EMI Details
    </div>

    <div style='font-size:12px;color:#444;line-height:1.8;'>
        Total Installments: <strong>{$emi_total}</strong><br>
        Paid Installments: <strong style='color:#16a34a;'>{$emi_paid}</strong><br>
        Pending Installments: <strong style='color:#dc2626;'>{$emi_pending}</strong>
    </div>
{$emi_table_html}
</div>
" : "") . "
        <div class='dur-box'>
            🗓️ &nbsp;<strong>Membership Period:</strong>
            &nbsp; {$payment_date} &nbsp;→&nbsp; {$month_due_date}
        </div>
        
        <div class='terms'>
            <strong>Terms &amp; Conditions</strong>
            <ul>
                <li>Membership fees once paid are non-refundable.</li>
                <li>Membership is non-transferable to another person.</li>
                <li>Gym timings must be strictly followed.</li>
                <li>Any damage to gym property will be chargeable.</li>
                <li>Management is not responsible for personal belongings.</li>
            </ul>
        </div>
        
        <div class='footer'>
            Thank you for choosing <strong>{$gym_name}</strong> 💪 &nbsp;·&nbsp; Stay Fit • Stay Strong
        </div>
        
    </div>
    ";

    /* ================= PDF GENERATE ================= */
    $dompdf = new Dompdf();
    $dompdf->set_option('isRemoteEnabled', true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $folder = "../../../receipts/";
    if (!file_exists($folder)) mkdir($folder, 0777, true);

    $file_name = "gym_" . $member_id . "_" . $payment_id . ".pdf";
    $file_path = $folder . $file_name;
    file_put_contents($file_path, $dompdf->output());

    /* Save receipt filename */
    $pdo->prepare("UPDATE payments SET receipt_file = ? WHERE id = ?")
        ->execute([$file_name, $payment_id]);

    $pdf_url = "/gym-management/receipts/" . $file_name;

    /* ================= NOTIFICATION ================= */
    $notif_title   = $payment_status === 'paid' ? "Payment Received" : "Payment Pending";
    $notif_message = $payment_status === 'paid'
        ? "Your payment of ₹{$final_price} has been received successfully."
        : "Your payment of ₹{$final_price} is pending. Please complete your payment.";

    createNotification($pdo, $member_id, $notif_title, $notif_message, "payment");

    /* ================= RESPONSE ================= */
    echo json_encode([
        "status"         => "success",
        "message"        => "Payment Processed Successfully",
        "member_id"      => $member_id,
        "payment_id"     => $payment_id,
        "payment_status" => $payment_status,
        "pdf"            => $pdf_url,
        "is_new_member"  => $is_new_member
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status"  => "error",
        "message" => $e->getMessage()
    ]);
}
