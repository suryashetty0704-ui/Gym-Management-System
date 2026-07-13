<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");
$page_name = "add-member";

$iname   = $_GET['name']    ?? '';
$phone   = $_GET['phone']   ?? '';
$plan_id = $_GET['plan_id'] ?? '';

$plans    = $pdo->query("SELECT id, plan_name, duration_days, price FROM membership_plans")->fetchAll(PDO::FETCH_ASSOC);
$trainers = $pdo->query("SELECT id, staff_name FROM staff WHERE role='Trainer' AND status='Active'")->fetchAll(PDO::FETCH_ASSOC);
$services = $pdo->query("SELECT id, plan_name, service_type, price, duration_days FROM service_plans ORDER BY service_type, plan_name")->fetchAll(PDO::FETCH_ASSOC);

$service_types = [];
foreach ($services as $s) {
    $service_types[$s['service_type']][] = $s;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Member</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
    <link rel="stylesheet" href="../../../assets/css/member/add-members.css">
</head>

<body class="bg-slate-50">
    <div class="flex h-screen bg-gray-50">

        <?php require_once("../../includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col w-full overflow-hidden">

            <?php require_once("../../includes/header.php"); ?>
            <?php require_once("../../includes/member-tabnav.php"); ?>

            <!-- TOAST -->
            <div id="toastArea"></div>

            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="max-w-5xl mx-auto space-y-2">

                    <!-- ── STEP BAR ── -->
                    <div class="bg-white border border-slate-200 rounded-xl px-5 py-2 mt-2 flex items-center shadow-sm">

                        <!-- Step 1 -->
                        <div class="flex items-center gap-2" id="stepBar1">
                            <div class="step-dot bg-violet-600 text-white" id="stepDot1">1</div>
                            <div>
                                <p class="text-xs font-semibold text-slate-700 leading-none" id="stepLabel1">Member Info</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Profile & plan</p>
                            </div>
                        </div>

                        <div class="flex-1 h-px bg-slate-200 mx-3" id="stepLine1"></div>

                        <!-- Step 2 -->
                        <div class="flex items-center gap-2" id="stepBar2">
                            <div class="step-dot bg-slate-100 text-slate-400" id="stepDot2">2</div>
                            <div>
                                <p class="text-xs font-medium text-slate-400 leading-none" id="stepLabel2">Extra Services</p>
                                <p class="text-[10px] text-slate-300 mt-0.5">Optional add-ons</p>
                            </div>
                        </div>

                        <div class="flex-1 h-px bg-slate-200 mx-3"></div>

                        <!-- Step 3 -->
                        <div class="flex items-center gap-2">
                            <div class="step-dot bg-slate-100 text-slate-400" id="stepDot3">3</div>
                            <div>
                                <p class="text-xs font-medium text-slate-400 leading-none">Payment</p>
                                <p class="text-[10px] text-slate-300 mt-0.5">Fees & billing</p>
                            </div>
                        </div>

                        <div class="flex-1 h-px bg-slate-200 mx-3"></div>

                        <!-- Step 4 -->
                        <div class="flex items-center gap-2">
                            <div class="step-dot bg-slate-100 text-slate-400">4</div>
                            <div>
                                <p class="text-xs font-medium text-slate-400 leading-none">Completed</p>
                            </div>
                        </div>

                    </div>

                    <!-- ── FORM CARD ── -->
                    <form id="memberForm" enctype="multipart/form-data" novalidate
                        class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

                        <!-- ══════════════════════════════════════
                             STEP 1 PANE
                        ══════════════════════════════════════ -->
                        <div id="step1Pane" class="step-pane">

                            <!-- ══ SECTION 1: PERSONAL INFO ══ -->
                            <div class="card-section">
                                <div class="text-[0.75rem]  font-medium">
                                    <i class="fa-solid fa-id-card"></i> Personal Information
                                </div>

                                <div class="flex gap-3 items-start">
                                    <!-- Avatar -->
                                    <div class="relative w-[65px] h-[65px]">
                                        <img id="avatarPreview"
                                            src="../../../assets/avatar.png"
                                            class="w-full h-full object-cover rounded-full border border-slate-200 cursor-pointer"
                                            onclick="document.getElementById('profile_photo').click()">

                                        <button
                                            type="button"
                                            onclick="document.getElementById('profile_photo').click()"
                                            class="absolute bottom-2 right-0 translate-x-1 translate-y-1 bg-violet-600 text-white rounded-full w-5 h-5 flex items-center justify-center shadow">
                                            <i class="fa-solid fa-pen text-[9px]"></i>
                                        </button>

                                        <input type="file"
                                            id="profile_photo"
                                            name="profile_photo"
                                            class="hidden"
                                            accept="image/*">
                                    </div>

                                    <!-- Fields -->
                                    <div class="flex-1 grid grid-cols-12 gap-x-3 gap-y-2">

                                        <div class="col-span-4">
                                            <label class="text-[13px]">Full Name <span class="req">*</span></label>
                                            <input name="member_name" value="<?= htmlspecialchars($iname) ?>"
                                                required placeholder="Enter full name" class="f-input">
                                        </div>

                                        <div class="col-span-3">
                                            <label class="text-[13px]">Phone <span class="req">*</span></label>
                                            <input name="phone" value="<?= htmlspecialchars($phone) ?>"
                                                required placeholder="10 digits"
                                                pattern="[0-9]{10}" maxlength="10" inputmode="numeric" class="f-input">
                                        </div>

                                        <div class="col-span-2">
                                            <label class="text-[13px]">Age</label>
                                            <input name="age" type="number" placeholder="e.g. 25" min="5" max="100" class="f-input">
                                        </div>

                                        <div class="col-span-2">
                                            <label class="text-[13px]">Gender</label>
                                            <select name="gender" class="f-input">
                                                <option value="">Select</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                            </select>
                                        </div>

                                        <div class="col-span-1">
                                            <label class="text-[13px]">Status</label>
                                            <select name="status" class="f-input">
                                                <option value="active">Active</option>
                                                <option value="blocked">Blocked</option>
                                            </select>
                                        </div>

                                        <div class="col-span-4">
                                            <label class="text-[13px]">Email</label>
                                            <input name="email" type="email" placeholder="rahulverma@email.com" class="f-input">
                                        </div>

                                        <div class="col-span-3">
                                            <label class="text-[13px]">Password <span class="req">*</span></label>
                                            <input type="password" name="password" required placeholder="Min 6 chars" class="f-input">
                                        </div>

                                        <div class="col-span-5">
                                            <label class="text-[13px]">Address</label>
                                            <input name="address" placeholder="Street, City, State" class="f-input">
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- ══ SECTION 2: EMERGENCY ══ -->
                            <div class="card-section">
                                <div class="text-[0.75rem] font-medium">
                                    <i class="fa-solid fa-phone-volume"></i> Emergency Contact
                                    <span class="ml-auto text-[10px] normal-case tracking-normal font-normal text-slate-400">Optional</span>
                                </div>
                                <div class="grid grid-cols-12 gap-x-3 gap-y-2">
                                    <div class="col-span-4">
                                        <label class="text-[13px]">Contact Number</label>
                                        <input name="emergency_contact" placeholder="10 digits"
                                            pattern="[0-9]{10}" maxlength="10" inputmode="numeric" class="f-input">
                                    </div>
                                    <div class="col-span-3">
                                        <label class="text-[13px]">Relation</label>
                                        <select name="emergency_relation" class="f-input">
                                            <option value="">Select</option>
                                            <option value="father">Father</option>
                                            <option value="mother">Mother</option>
                                            <option value="friend">Friend</option>
                                            <option value="spouse">Spouse</option>
                                            <option value="sibling">Sibling</option>
                                            <option value="others">Others</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- ══ SECTION 3: MEMBERSHIP ══ -->
                            <div class="card-section">
                                <div class="text-[0.75rem] font-medium">
                                    <i class="fa-solid fa-id-badge"></i> Membership Details
                                </div>
                                <div class="grid grid-cols-12 gap-x-3 gap-y-2">

                                    <div class="col-span-3">
                                        <label class="text-[13px]">Plan <span class="req">*</span></label>
                                        <select name="plan_id" id="planSelect" required class="f-input">
                                            <option value="">Select Plan</option>
                                            <?php foreach ($plans as $p): ?>
                                                <option value="<?= $p['id'] ?>"
                                                    data-days="<?= $p['duration_days'] ?>"
                                                    data-price="<?= $p['price'] ?>"
                                                    <?= ($plan_id == $p['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['plan_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-span-3">
                                        <label class="text-[13px]">Trainer <span class="req">*</span></label>
                                        <select name="trainer_id" required class="f-input">
                                            <option value="">Select Trainer</option>
                                            <?php foreach ($trainers as $t): ?>
                                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['staff_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-span-3">
                                        <label class="text-[13px]">Join Date <span class="req">*</span></label>
                                        <input type="date" name="join_date" id="joinDate" required class="f-input">
                                    </div>

                                    <div class="col-span-3">
                                        <label class="text-[13px]">Expire Date</label>
                                        <input type="date" name="expire_date" id="expireDate" readonly class="f-input readonly">
                                    </div>

                                </div>
                            </div>

                            <!-- ══ STEP 1 FOOTER ══ -->
                            <div class="card-section flex items-center justify-between bg-slate-50">
                                <p class="text-xs text-slate-400">
                                    <span class="text-red-400">*</span> Required fields
                                </p>
                                <button id="nextBtn" type="button">
                                    Next
                                    <i class="fa-solid fa-arrow-right text-xs"></i>
                                </button>
                            </div>

                        </div><!-- /step1Pane -->


                        <!-- ══════════════════════════════════════
                             STEP 2 PANE
                        ══════════════════════════════════════ -->
                        <div id="step2Pane" class="step-pane hidden">

                            <!-- ══ SECTION 4: EXTRA SERVICES ══ -->
                            <?php if (!empty($services)): ?>
                                <div class="card-section">
                                    <div class="text-[0.75rem] ">
                                        <i class="fa-solid fa-layer-group"></i>
                                        Extra Services
                                        <span class="ml-auto text-[10px] normal-case tracking-normal font-normal text-slate-400">Optional — select multiple</span>
                                    </div>

                                    <!-- Selected chips -->
                                    <div id="selectedChipsWrap" class="hidden mb-2">
                                        <div id="selectedChips"></div>
                                    </div>

                                    <!-- Search + filters -->
                                    <div class="flex flex-wrap gap-2 mb-2">
                                        <input id="svcSearch" type="text" placeholder="Search services…"
                                            class="f-input" style="max-width:190px;">

                                        <div class="flex gap-1.5 flex-wrap" id="typePills">
                                            <button type="button" class="type-pill active" data-type="all">All</button>
                                            <?php foreach (array_keys($service_types) as $type): ?>
                                                <button type="button" class="type-pill" data-type="<?= htmlspecialchars($type) ?>">
                                                    <?= htmlspecialchars($type) ?>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- Service grid — fixed 6 cols -->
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
                                                <input type="checkbox" name="service_ids[]"
                                                    value="<?= $svc['id'] ?>"
                                                    data-label="<?= htmlspecialchars($svc['plan_name']) ?>"
                                                    data-icon="<?= $icon ?>"
                                                    class="svc-checkbox">
                                                <!-- Tooltip -->
                                                <div class="svc-tooltip"><?= htmlspecialchars($svc['plan_name']) ?></div>
                                                <div class="svc-chip-inner">
                                                    <div class="svc-icon-wrap">
                                                        <i class="fa-solid <?= $icon ?>"></i>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <div class="text-xs font-semibold text-slate-700 truncate leading-tight">
                                                            <?= htmlspecialchars($svc['plan_name']) ?>
                                                        </div>
                                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                                            ₹<?= number_format($svc['price']) ?> · <?= $svc['duration_days'] ?>d
                                                        </div>
                                                    </div>
                                                    <i class="fa-solid fa-check svc-check"></i>
                                                </div>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>

                                    <div id="noResult">
                                        <i class="fa-solid fa-magnifying-glass text-slate-300 text-xl mb-1 block"></i>
                                        No services found
                                    </div>

                                    <!-- View More / Less — small centered pill -->
                                    <div class="flex justify-center mt-1">
                                        <button type="button" id="viewMoreBtn">
                                            <i class="fa-solid fa-chevron-down text-[10px] mr-1"></i>
                                            <span id="viewMoreLabel">View More</span>
                                            <span id="viewMoreCount" class="ml-1 text-violet-400 font-normal"></span>
                                        </button>
                                    </div>

                                </div>
                            <?php else: ?>
                                <!-- No services available fallback -->
                                <div class="card-section">
                                    <div class="text-[0.75rem] ">
                                        <i class="fa-solid fa-layer-group"></i> Extra Services
                                    </div>
                                    <p class="text-xs text-slate-400 py-4 text-center">No extra services available.</p>
                                </div>
                            <?php endif; ?>

                            <!-- ══ STEP 2 FOOTER ══ -->
                            <div class="card-section flex items-center justify-between bg-slate-50">
                                <button id="backBtn" type="button">
                                    <i class="fa-solid fa-arrow-left text-xs"></i>
                                    Back
                                </button>

                                <div class="flex items-center gap-2">
                                    <button id="skipBtn" type="submit">
                                        <i class="fa-solid fa-forward-step text-xs"></i>
                                        Skip &amp; Add Member
                                    </button>
                                    <button id="submitBtn" type="submit">
                                        <i class="fa-solid fa-user-plus text-xs"></i>
                                        Add Member
                                    </button>
                                </div>
                            </div>

                        </div><!-- /step2Pane -->

                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="../../../assets/js/members/add-member.js"></script>
    <script src="<?= ASSETS_URL ?>js/global.js"></script>
</body>

</html>