<?php
session_start();
// require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");
$page_name = "add-payment";
$payment_id = $_GET['payment_id'] ?? null;
$member_id = $_GET['member_id'] ?? null;
if ($payment_id && $member_id) {

    $stmt = $pdo->prepare("
        SELECT m.id, m.member_name, m.plan_id
        FROM members m
        WHERE m.id = ?
    ");
    $stmt->execute([$member_id]);
    $m = $stmt->fetch();

    if ($m) {
        $_SESSION['temp_member'] = [
            'member_id' => $m['id'],
            'member_name' => $m['member_name'],
            'plan_id' => $m['plan_id'],
            'join_date' => date('Y-m-d')
        ];
    }
}
$existingInstallments = [];

if ($payment_id) {
    $stmt = $pdo->prepare("
       SELECT 
    id,
    installment_no,
    amount,
    due_date,
    status,
    paid_date
FROM payment_installments 
WHERE payment_id = ?
ORDER BY installment_no ASC
    ");
    $stmt->execute([$payment_id]);
    $existingInstallments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
$step = 2;

$members = $pdo->query("
    SELECT members.id, members.member_name, members.plan_id, membership_plans.price
    FROM members
    LEFT JOIN membership_plans ON members.plan_id = membership_plans.id
")->fetchAll(PDO::FETCH_ASSOC);

$plans = $pdo->query("SELECT id, plan_name, price, duration_days FROM membership_plans")->fetchAll(PDO::FETCH_ASSOC);

$services = $pdo->query("SELECT id, plan_name, service_type, price, duration_days FROM service_plans ORDER BY service_type, plan_name")->fetchAll(PDO::FETCH_ASSOC);

$memberServices = [];
$rows = $pdo->query("SELECT id, service_ids FROM members")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    if (!empty($r['service_ids'])) {
        $memberServices[$r['id']] = array_map('intval', explode(',', $r['service_ids']));
    }
}

if (isset($_GET['renew_member_id'])) {

    $member_id = $_GET['renew_member_id'];

    $stmt = $pdo->prepare("
        SELECT id, member_name, plan_id 
        FROM members WHERE id = ?
    ");
    $stmt->execute([$member_id]);
    $m = $stmt->fetch();

    $_SESSION['temp_member'] = [
        'member_id' => $m['id'],
        'member_name' => $m['member_name'],
        'plan_id' => $m['plan_id'],
        'join_date' => date('Y-m-d')
    ];
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
    <link rel="stylesheet" href="../../../assets/css/payment/add-payment.css">
</head>

<body class="bg-slate-50 h-screen ">
    <div class="flex h-screen ">

        <?php require_once("../../includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col w-full ">

            <?php require_once("../../includes/header.php"); ?>
            <?php require_once("../../includes/payment-tabnav.php"); ?>

            <div id="toastArea"></div>

            <main class="flex-1 overflow-auto p-3">
                <div class="max-w-5xl mx-auto space-y-2">

                    <!-- ── STEP BAR ── -->
                    <div class="bg-white border border-slate-200 rounded-xl px-5 py-2.5 flex items-center shadow-sm">
                        <div class="flex items-center gap-2">
                            <div class="step-dot <?= $step >= 1 ? 'bg-violet-600 text-white' : 'bg-slate-100 text-slate-400' ?>">
                                <?= $step > 1 ? '<i class="fa-solid fa-check text-[10px]"></i>' : '1' ?>
                            </div>
                            <div>
                                <p class="text-xs font-semibold <?= $step >= 1 ? 'text-slate-700' : 'text-slate-400' ?> leading-none">Member Info</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Profile & plan</p>
                            </div>
                        </div>
                        <div class="flex-1 h-px <?= $step >= 2 ? 'bg-violet-400' : 'bg-slate-200' ?> mx-3"></div>
                        <div class="flex items-center gap-2">
                            <div class="step-dot <?= $step >= 2 ? 'bg-violet-600 text-white' : 'bg-slate-100 text-slate-400' ?>">
                                <?= $step > 2 ? '<i class="fa-solid fa-check text-[10px]"></i>' : '2' ?>
                            </div>
                            <div>
                                <p class="text-xs font-semibold <?= $step >= 2 ? 'text-slate-700' : 'text-slate-400' ?> leading-none">Payment</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Fees & billing</p>
                            </div>
                        </div>
                        <div class="flex-1 h-px <?= $step >= 3 ? 'bg-violet-400' : 'bg-slate-200' ?> mx-3"></div>
                        <div class="flex items-center gap-2">
                            <div class="step-dot <?= $step >= 3 ? 'bg-violet-600 text-white' : 'bg-slate-100 text-slate-400' ?>">3</div>
                            <div>
                                <p class="text-xs font-semibold <?= $step >= 3 ? 'text-slate-700' : 'text-slate-400' ?> leading-none">Completed</p>
                            </div>
                        </div>
                    </div>

                    <!-- ── FORM CARD ── -->
                    <form id="paymentForm" class="bg-white border border-slate-200 rounded-xl shadow-sm ">

                        <!-- ══ PAYMENT DETAILS ══ -->
                        <div class="card-section">
                            <div class="text-[0.75rem] font-medium">
                                <i class="fa-solid fa-credit-card"></i> Payment Details
                            </div>
                            <div class="grid grid-cols-12 gap-x-3 gap-y-2">

                                <div class="col-span-3">
                                    <label class="text-[13px]">Member <span class="req">*</span></label>
                                    <?php $selectedMemberId = $_SESSION['temp_member']['member_id'] ?? ''; ?>
                                    <select name="member_id" id="memberSelect" required class="f-input">
                                        <option value="">Select Member</option>
                                        <?php foreach ($members as $mb): ?>
                                            <option value="<?= $mb['id'] ?>"
                                                data-plan-id="<?= $mb['plan_id'] ?>"
                                                <?= ($selectedMemberId == $mb['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($mb['member_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-span-3">
                                    <label class="text-[13px]">Plan <span class="req">*</span></label>
                                    <select name="membership_plan_id" id="planSelect" required class="f-input">
                                        <option value="">Select Plan</option>
                                        <?php foreach ($plans as $p): ?>
                                            <option value="<?= $p['id'] ?>"
                                                data-price="<?= $p['price'] ?>"
                                                data-duration="<?= $p['duration_days'] ?>">
                                                <?= htmlspecialchars($p['plan_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-span-2">
                                    <label class="text-[13px]">Plan Amount</label>
                                    <input type="number" name="amount" id="amount" readonly class="f-input readonly" placeholder="₹0">
                                </div>

                                <div class="col-span-2">
                                    <label class="text-[13px]">Discount</label>
                                    <input type="number" name="discount" id="discount" value="0" min="0" class="f-input" placeholder="₹0">
                                </div>
                                <div class="col-span-3">
                                    <label class="text-[13px]">Payment Type</label>
                                    <select id="paymentType" name="payment_type" class="f-input">
                                        <option value="full">Full Payment</option>
                                        <option value="emi">Installment (EMI)</option>
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="text-[13px]">Payment Method</label>
                                    <select name="payment_method" class="f-input">
                                        <option value="cash">Cash</option>
                                        <option value="upi">UPI</option>
                                        <option value="card">Card</option>
                                    </select>
                                </div>

                                <div class="col-span-3">
                                    <label class="text-[13px]">Payment Status <span class="req">*</span></label>
                                    <select name="payment_status" required class="f-input">
                                        <option value="paid">Paid</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>

                                <div class="col-span-3">
                                    <label class="text-[13px]">Payment Date <span class="req">*</span></label>
                                    <input type="date" name="payment_date" id="paymentDate" required class="f-input">
                                </div>

                                <div class="col-span-3">
                                    <label class="text-[13px]">Payment Time</label>
                                    <input type="time" name="payment_time" id="paymentTime" class="f-input">
                                </div>

                                <div class="col-span-3">
                                    <label class="text-[13px]">Next Due Date</label>
                                    <input type="date" name="month_due_date" id="dueDate" class="f-input readonly" readonly>
                                </div>

                                <div class="col-span-3">
                                    <label class="text-[13px]">Final Price</label>
                                    <input type="number" name="final_price" id="finalPrice" readonly class="f-input readonly" placeholder="₹0">
                                </div>
                                <div id="emiSection" class="col-span-12 hidden grid grid-cols-12 gap-3">

                                    <div class="col-span-3">
                                        <label class="text-[13px]">No. of Installments</label>
                                        <input type="number" id="installments" name="installments" class="f-input" min="2">
                                    </div>

                                    <div class="col-span-3">
                                        <label class="text-[13px]">First Payment</label>
                                        <input type="number" id="firstPayment" name="first_payment" class="f-input">
                                    </div>

                                    <div class="col-span-3">
                                        <label class="text-[13px]">EMI Amount</label>
                                        <input type="number" id="emiAmount" class="f-input readonly" readonly>
                                    </div>
                                    <div id="installmentList" class="col-span-12 mt-2 text-sm"></div>
                                </div>
                            </div>
                        </div>

                        <!-- ══ EXTRA SERVICES ══ -->
                        <?php if (!empty($services)): ?>
                            <div class="card-section">
                                <div class="text-[0.75rem] font-medium">
                                    <i class="fa-solid fa-layer-group"></i>
                                    Extra Services
                                    <div class="ml-auto flex items-center gap-2">
                                        <span id="svcCountBadge" class="hidden">
                                            <i class="fa-solid fa-circle-check text-[9px]"></i>
                                            <span id="svcCountText">0 selected</span>
                                            <span id="svcAmtText" class="opacity-60 font-normal">· ₹0</span>
                                        </span>
                                        <span class="text-[10px] normal-case tracking-normal font-normal text-slate-400">Optional — adds to total</span>
                                    </div>
                                </div>

                                <!-- Search + filters -->
                                <div class="flex flex-wrap gap-2 mb-2">
                                    <input id="svcSearch" type="text" placeholder="Search services…" class="f-input" style="max-width:190px;">
                                    <div class="flex gap-1.5 flex-wrap" id="typePills">
                                        <button type="button" class="type-pill active" data-type="all">All</button>
                                        <?php
                                        $types = array_unique(array_column($services, 'service_type'));
                                        foreach ($types as $type):
                                            if (empty(trim($type))) continue;
                                        ?>
                                            <button type="button" class="type-pill" data-type="<?= htmlspecialchars($type) ?>">
                                                <?= htmlspecialchars($type) ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!-- 6-col grid -->
                                <div id="svcGrid" class="grid grid-cols-6 gap-1.5">
                                    <?php foreach ($services as $svc):
                                        $icon = 'fa-layer-group';
                                        $t = strtolower($svc['service_type'] ?? '');
                                        if (str_contains($t, 'zumba'))     $icon = 'fa-music';
                                        elseif (str_contains($t, 'yoga'))  $icon = 'fa-spa';
                                        elseif (str_contains($t, 'swim'))  $icon = 'fa-person-swimming';
                                        elseif (str_contains($t, 'train')) $icon = 'fa-dumbbell';
                                    ?>
                                        <label class="svc-chip"
                                            data-name="<?= strtolower(htmlspecialchars($svc['plan_name'])) ?>"
                                            data-type="<?= htmlspecialchars($svc['service_type']) ?>">
                                            <input type="checkbox"
                                                name="service_ids[]"
                                                value="<?= $svc['id'] ?>"
                                                data-label="<?= htmlspecialchars($svc['plan_name']) ?>"
                                                data-price="<?= $svc['price'] ?>"
                                                data-icon="<?= $icon ?>"
                                                class="svc-checkbox">
                                            <div class="svc-tooltip"><?= htmlspecialchars($svc['plan_name']) ?></div>
                                            <div class="svc-chip-inner">
                                                <div class="svc-icon-wrap">
                                                    <i class="fa-solid <?= $icon ?>"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="text-xs font-semibold text-slate-700 truncate leading-tight">
                                                        <?= htmlspecialchars($svc['plan_name']) ?>
                                                    </div>
                                                    <div class="text-[10px] mt-0.5">
                                                        ₹<?= number_format($svc['price']) ?> · <?= $svc['duration_days'] ?>d
                                                    </div>
                                                </div>
                                                <i class="fa-solid fa-check svc-check"></i>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                                <div id="noResult">
                                    <i class="fa-solid fa-magnifying-glass" style="font-size:18px;opacity:.3;display:block;margin-bottom:4px;"></i>
                                    No services found
                                </div>

                                <!-- View More pill -->
                                <div class="flex justify-center mt-1">
                                    <button type="button" id="viewMoreBtn">
                                        <i class="fa-solid fa-chevron-down text-[10px] mr-1"></i>
                                        <span id="viewMoreLabel">View More</span>
                                        <span id="viewMoreCount" class="ml-1 text-violet-400 font-normal"></span>
                                    </button>
                                </div>

                            </div>
                        <?php endif; ?>

                        <!-- ══ COMPACT FOOTER: price bar + button ══ -->
                        <div class="card-section flex items-center justify-between bg-slate-50">

                            <!-- Compact price bar -->
                            <div class="price-bar flex items-center justify-between gap-4 max-w-[380px] w-full">

                                <div class="flex flex-col gap-1">

                                    <div class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">
                                        Total Payable
                                    </div>



                                    <div id="priceBreakdown" class="text-[14px] ">
                                        Plan: ₹0 + Services: ₹0 − Discount: ₹0
                                    </div>
                                    <div class="text-xl font-bold text-slate-800">
                                        Total Amount
                                        ₹<span id="totalDisplay">0</span>
                                    </div>
                                    <!-- Paid / Pending -->
                                    <div class="flex gap-2 mt-1 text-[12px] font-medium">

                                        <div class="bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-md">
                                            Payment: ₹<span id="paidAmount">0</span>
                                        </div>

                                        <div class="bg-rose-50 text-rose-600 px-2 py-0.5 rounded-md">
                                            Pending: ₹<span id="pendingAmount">0</span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- Right side -->
                            <div class="flex flex-col items-end gap-1.5 flex-shrink-0">
                                <p class="text-xs text-slate-400"><span class="text-red-400">*</span> Required fields</p>
                                <button id="submitBtn" type="submit">
                                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                                    Save Payment
                                </button>
                            </div>

                        </div>

                    </form>

                    <div id="debugBox" style="display:none;"></div>

                </div>
            </main>
        </div>
    </div>

    <!-- ── SUCCESS MODAL ── -->
    <div id="successModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="modal-box">
            <div class="flex items-center gap-3 mb-3 pb-3 border-b border-slate-100">
                <div style="width:40px;height:40px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-check text-emerald-600"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-base">Payment Successful! 🎉</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Member: <span id="memberNameText" class="font-semibold text-slate-700"></span>
                        &nbsp;·&nbsp; ID: <span id="memberIdText" class="font-semibold text-slate-700"></span>
                    </p>
                </div>
            </div>
            <iframe id="pdfFrame" class="w-full border border-slate-200 rounded-lg" style="height:380px;"></iframe>
            <div class="flex justify-between mt-3">
                <a id="downloadBtn" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-sm font-semibold transition" target="_blank">
                    <i class="fa-solid fa-download text-xs"></i> Download
                </a>
                <button onclick="goAddMember()" style="background:#7c3aed;color:#fff;border:none;padding:8px 20px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-family:inherit;">
                    <i class="fa-solid fa-arrow-right text-xs"></i> Continue
                </button>
            </div>
        </div>
    </div>

    <script>
        const ALL_SERVICES = <?= json_encode($services) ?>;
        const MEMBER_SERVICES = <?= json_encode($memberServices) ?>;
    </script>

    <script src="../../../assets/js/payment/add-payment.js"></script>

    <script src="<?= ASSETS_URL ?>js/global.js"></script>
    <script>
        const TEMP_MEMBER = <?= json_encode($_SESSION['temp_member'] ?? null) ?>;
    </script>
    <script>
        const EXISTING_EMI = <?= json_encode($existingInstallments) ?>;
    </script>
    <script>
        const FROM_EMI = <?= isset($_GET['payment_id']) ? 'true' : 'false' ?>;
    </script>
</body>

</html>