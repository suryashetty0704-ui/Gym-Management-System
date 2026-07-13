<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");
$page_name = "manage-members";

/* ================================
   FETCH DATA (WITH EXPIRE DATE)
================================ */
$members = $pdo->query("
    SELECT
        members.*,
        membership_plans.plan_name,
        membership_plans.duration_days,

        --  EXPIRE DATE CALCULATION
      members.expire_date,
      pay.payment_type,

        staff.staff_name AS trainer_name,
        GROUP_CONCAT(service_plans.plan_name SEPARATOR ', ') AS service_names

    FROM members 
    LEFT JOIN membership_plans ON members.plan_id = membership_plans.id
    LEFT JOIN staff ON members.trainer_id = staff.id
 LEFT JOIN service_plans 
    ON FIND_IN_SET(service_plans.id, members.service_ids)

LEFT JOIN payments pay 
ON pay.id = (
    SELECT p.id 
    FROM payments p 
    WHERE p.member_id = members.id 
    ORDER BY p.id DESC 
    LIMIT 1
)
    WHERE members.is_deleted = 0
    GROUP BY members.id
    ORDER BY members.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
$installments = $pdo->query("
    SELECT pi.*, p.member_id 
    FROM payment_installments pi
    JOIN payments p ON p.id = pi.payment_id
")->fetchAll(PDO::FETCH_ASSOC);
/* ================================
   OTHER DATA
================================ */
$plans = $pdo->query("
    SELECT id, plan_name FROM membership_plans
")->fetchAll(PDO::FETCH_ASSOC);

$trainers = $pdo->query("
    SELECT id, staff_name 
    FROM staff 
    WHERE role='Trainer' AND status='Active'
")->fetchAll(PDO::FETCH_ASSOC);

/* ================================
   FILTER DATA
================================ */
$planNames = array_unique(array_column($members, 'plan_name'));
sort($planNames);
$gymName = 'Gym Management';
try {
    $gym = $pdo->query("SELECT gym_name FROM gym_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if ($gym && !empty($gym['gym_name'])) $gymName = $gym['gym_name'];
} catch (Exception $e) {}
/* ================================
   DEBUG (OPTIONAL)
   Uncomment to check expire date
================================ */
// echo "<pre>";
// print_r($members);
// exit;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Members</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
    <link rel="stylesheet" href="../../../assets/css/member/manage-members.css">
</head>

<body class="bg-slate-50">

    <!-- ================================
     TOAST (PHP-triggered)
================================ -->
    <?php
    $toast      = $_GET['toast'] ?? '';
    $toastMsg   = '';
    $toastColor = 'bg-green-600';
    $toastIcon  = 'fa-circle-check';
    if ($toast === 'updated') {
        $toastMsg = 'Member updated successfully!';
    }
    if ($toast === 'deleted') {
        $toastMsg = 'Member deleted.';
        $toastColor = 'bg-red-500';
        $toastIcon = 'fa-trash';
    }
    if ($toast === 'assigned') {
        $toastMsg = 'Trainer assigned successfully!';
    }
    ?>
    <?php if ($toastMsg): ?>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                showToast("<?= $toastMsg ?>", "<?= ($toastColor === 'bg-red-500') ? 'error' : 'success' ?>");
                if (window.history.replaceState) {
                    const cleanUrl = window.location.pathname + window.location.search
                        .replace(/[?&]toast=[^&]*/g, '').replace(/^&/, '?').replace(/\?$/, '');
                    window.history.replaceState(null, '', cleanUrl);
                }
            });
        </script>
    <?php endif; ?>

    <!-- ================================
     LAYOUT
================================ -->
    <div class="flex h-screen overflow-hidden">
        <?php require_once("../../includes/sidebar.php"); ?>
        <div class="flex-1 flex flex-col w-full overflow-hidden">
            <?php require_once("../../includes/header.php"); ?>
            <?php require_once("../../includes/member-tabnav.php"); ?>

            <main class="flex-1 flex justify-center pt-2 px-3 sm:px-4 pb-4 overflow-y-auto overflow-x-hidden">
                <div class="w-full max-w-6xl">

                    <!-- CARD -->
                    <div class="bg-white border rounded-xl shadow-sm p-4">

                        <!-- Card Header -->
                        <div class="mb-3 flex items-center justify-between flex-wrap gap-2">
                            <div class="flex items-center gap-3">
                                <h2 class="font-semibold flex items-center gap-2">
                                    <i class="fa-solid fa-users text-purple-600"></i>
                                    Member Management
                                </h2>

                                <!-- ════════════════════════════════════
                                     UNDO / REDO TOOLBAR  (MS Word style)
                                ════════════════════════════════════ -->
                                <div class="toolbar-wrapper" id="undoRedoToolbar">
                                    <!-- Undo -->
                                    <button
                                        id="undoBtn"
                                        class="toolbar-btn"
                                        data-tip="Undo (Ctrl+Z)"
                                        onclick="handleUndo()"
                                        disabled>
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </button>

                                    <!-- Redo -->
                                    <button
                                        id="redoBtn"
                                        class="toolbar-btn"
                                        data-tip="Redo (Ctrl+Y)"
                                        onclick="handleRedo()"
                                        disabled>
                                        <i class="fa-solid fa-rotate-right"></i>
                                    </button>

                                    <div class="toolbar-divider"></div>

                                    <!-- History count badge -->
                                    <div class="flex items-center gap-1 px-1 select-none" id="historyInfo">
                                        <span class="text-xs text-gray-400 font-medium">History:</span>
                                        <span class="history-badge" id="undoCountBadge" style="background:#e5e7eb;color:#9ca3af">0</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bulk Assign button -->
                            <button id="bulkAssignBtn" onclick="openAssignModal()"
                                class="hidden bg-purple-600 hover:bg-purple-700 text-white px-4 py-1.5 rounded text-sm shadow items-center gap-2">
                                <i class="fa-solid fa-user-plus"></i>
                                Assign Trainer (<span id="bulkCount">0</span>)
                            </button>
                        </div>

                        <!-- FILTERS -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <div class="relative">
                                <input type="text" id="searchInput" placeholder="Search name / phone…"
                                    class="border pl-8 pr-3 py-1.5 rounded text-sm w-48 focus:ring-2 focus:ring-purple-400 outline-none">
                                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-gray-400 text-xs"></i>
                            </div>

                            <select id="filterPlan" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Plans</option>
                                <?php foreach ($planNames as $pn): if (!$pn) continue; ?>
                                    <option value="<?= htmlspecialchars($pn) ?>"><?= htmlspecialchars($pn) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <select id="filterTrainer" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Trainers</option>
                                <option value="unassigned">Not Assigned</option>
                                <?php foreach ($trainers as $t): ?>
                                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['staff_name']) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <select id="filterStatus" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="blocked">Blocked</option>
                            </select>
                            <select id="filterExpire" class="border px-3 py-1.5 rounded text-sm">
                                <option value="">All Expiry</option>

                                <optgroup label="Expired">
                                    <option value="expired">All Expired</option>
                                    <option value="expired_today">Expired Today</option>
                                    <option value="expired_week">Expired (7 Days)</option>
                                    <option value="expired_month">Expired (1 Month)</option>
                                    <option value="expired_6month">Expired (6 Month)</option>
                                    <option value="custom_expired">Custom Expired</option>
                                </optgroup>

                                <optgroup label="Expiring Soon">
                                    <option value="soon">All Expiring</option>
                                    <option value="soon_today">Expiring Today</option>
                                    <option value="soon_week">Expiring (7 Days)</option>
                                    <option value="soon_month">Expiring (1 Month)</option>
                                    <option value="soon_6month">Expiring (6 Month)</option>
                                    <option value="custom_expiring">Custom Expiring</option>
                                </optgroup>

                            </select>
                            <select id="filterPaymentType" class="border px-3 py-1.5 rounded text-sm">
                                <option value="">All Payments</option>
                                <option value="full">Full Payment</option>
                                <option value="emi">EMI</option>
                            </select>
                            <div id="customDateBox" class="hidden flex gap-2 items-center">
                                <input type="date" id="startDate" class="border px-2 py-1 rounded text-sm">
                                <span class="text-xs text-gray-500">to</span>
                                <input type="date" id="endDate" class="border px-2 py-1 rounded text-sm">

                                <!-- APPLY BUTTON -->
                                <button id="applyCustomFilter"
                                    class="bg-purple-600 text-white px-3 py-1 rounded text-xs hover:bg-purple-700">
                                    Apply
                                </button>
                            </div>
                            <button onclick="resetFilters()"
                                class="text-xs text-gray-500 hover:text-purple-600 border px-3 py-1.5 rounded">
                                <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                            </button>

                            <div class="ml-auto flex items-center gap-2 text-xs text-gray-500">
                                <span>Show</span>
                                <select id="perPageSelect" class="border px-2 py-1 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                    <option value="10">10</option>
                                    <option value="20" selected>20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">All</option>
                                </select>
                                <!-- <span id="rowCount" class="text-gray-400"></span> -->
                            </div>
                        </div>

                        <!-- SCROLLABLE TABLE -->
                        <div id="tableWrapper">
                            <table class="w-full text-sm" id="memberTable">
                                <thead class="bg-purple-600 text-white">
                                    <tr>
                                        <th class="px-3 py-2 w-8">
                                            <input type="checkbox" id="selectAllChk"
                                                class="accent-white cursor-pointer"
                                                onchange="toggleSelectAll(this.checked)">
                                        </th>
                                        <th class="px-3 py-2 text-left whitespace-nowrap">Sl.No</th>
                                        <th class="px-3 py-2 text-left cursor-pointer select-none whitespace-nowrap" onclick="sortTable(0)">
                                            ID <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 cursor-pointer select-none whitespace-nowrap" onclick="sortTable(1)">
                                            Member Name <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 whitespace-nowrap">Phone</th>
                                        <th class="text-left px-2 whitespace-nowrap">Plan</th>
                                        <th class="text-left px-2 whitespace-nowrap">Services</th>
                                        <th class="text-left px-2 whitespace-nowrap">Trainer</th>
                                        <th class="text-left px-2 cursor-pointer select-none whitespace-nowrap" onclick="sortTable(6)">
                                            Join Date <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th>Expire Date</th>
                                        <th class="text-left px-2 whitespace-nowrap">Status</th>
                                        <th class="text-left px-2 whitespace-nowrap">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody"></tbody>
                            </table>

                            <div id="noResults" class="hidden text-center py-10 text-gray-400 text-sm">
                                <i class="fa-solid fa-users-slash text-2xl mb-2 block"></i>
                                No members match your filters.
                            </div>
                        </div>

                        <!-- FOOTER PAGINATION -->
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t pt-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span id="paginationInfo" class="text-xs text-gray-500"></span>
                                <button id="loadMoreBtn" onclick="loadMore()"
                                    class="hidden text-xs bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 px-3 py-1.5 rounded font-medium">
                                    <i class="fa-solid fa-plus mr-1"></i>Load +<span id="loadMoreCount">20</span> More
                                </button>
                                <button id="viewAllBtn" onclick="viewAll()"
                                    class="hidden text-xs bg-gray-50 hover:bg-gray-100 text-gray-600 border px-3 py-1.5 rounded font-medium">
                                    <i class="fa-solid fa-eye mr-1"></i>View All
                                </button>
                            </div>
                            <div class="flex items-center gap-1" id="pageControls">
                                <button id="prevBtn" onclick="goToPage(currentPage - 1)"
                                    class="page-btn text-xs border px-2.5 py-1.5 rounded text-gray-600 hover:bg-gray-100 disabled:opacity-40">
                                    <i class="fa-solid fa-chevron-left"></i> Prev
                                </button>
                                <div id="pageNumbers" class="flex gap-1"></div>
                                <button id="nextBtn" onclick="goToPage(currentPage + 1)"
                                    class="page-btn text-xs border px-2.5 py-1.5 rounded text-gray-600 hover:bg-gray-100 disabled:opacity-40">
                                    Next <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>

                    </div><!-- /card -->
                </div>
            </main>
        </div>
    </div>


    <!-- ================================
     EDIT MODAL
================================ -->
    <div id="editModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-4xl rounded-xl shadow-xl max-h-[90vh] overflow-y-auto">
            <div class="bg-purple-700 flex items-center justify-between px-6 py-4 border-b sticky top-0 z-10">
                <i class="fa-solid fa-user-pen text-white"></i>
                <h2 class="text-lg font-semibold text-white">Edit Member</h2>
                <button onclick="closeEditModal()" class="text-white hover:text-purple-200">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="editForm" class="p-6 space-y-6">
                <input type="hidden" name="id" id="edit_id">
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="font-semibold text-gray-700 border-b pb-1">Basic Information</h3>
                        <div>
                            <label class="text-xs text-gray-600">Member Name *</label>
                            <input type="text" name="member_name" id="edit_name" maxlength="100"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none"
                                placeholder="Enter member name" required>
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Phone</label>
                            <input type="text" name="phone" id="edit_phone" maxlength="15"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none"
                                placeholder="e.g. 9876543210">
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Join Date</label>
                            <input type="date" name="join_date" id="edit_join"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h3 class="font-semibold text-gray-700 border-b pb-1">Plan & Assignment</h3>
                        <div>
                            <label class="text-xs text-gray-600">Membership Plan</label>
                            <select name="plan_id" id="edit_plan"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <?php foreach ($plans as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['plan_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Assigned Trainer</label>
                            <select name="trainer_id" id="edit_trainer"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">-- No Trainer --</option>
                                <?php foreach ($trainers as $t): ?>
                                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['staff_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Status</label>
                            <div class="flex items-center gap-4 mt-1 text-sm">
                                <label><input type="radio" name="status" id="editStatusActive" value="active"> Active</label>
                                <label><input type="radio" name="status" id="editStatusBlocked" value="blocked"> Blocked</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 border-t pt-4">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded text-sm shadow">
                        Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- ================================
     BULK ASSIGN TRAINER MODAL
================================ -->
    <div id="assignModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-sm rounded-xl shadow-xl p-6 text-center">
            <div class="flex justify-center mb-3">
                <div class="bg-purple-100 text-purple-600 rounded-full w-14 h-14 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Assign Trainer</h3>
            <p class="text-sm text-gray-500 mb-4">
                Assign trainer to <span id="selectedCount" class="font-bold text-purple-600">0</span> selected member(s).
            </p>
            <select id="bulkTrainerSelect"
                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none mb-4">
                <option value="">-- Select Trainer --</option>
                <?php foreach ($trainers as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['staff_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeAssignModal()"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">Cancel</button>
                <button onclick="submitBulkAssign()"
                    class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded text-sm shadow">
                    Assign Trainer
                </button>
            </div>
        </div>
    </div>


    <!-- ================================
     DELETE MODAL
================================ -->
    <div id="deleteModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-sm rounded-xl shadow-xl p-6 text-center">
            <div class="flex justify-center mb-3">
                <div class="bg-red-100 text-red-600 rounded-full w-14 h-14 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Delete Member?</h3>
            <p class="text-sm text-gray-500 mb-5">
                Are you sure you want to delete
                <span id="deleteMemberName" class="font-semibold text-gray-800"></span>?
                <br><span class="text-xs text-gray-400">You can undo this action using Ctrl+Z or the toolbar.</span>
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">Cancel</button>
                <button id="confirmDeleteBtn"
                    class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-sm shadow">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>



    <div id="toastArea" class="fixed top-5 right-5 z-[9999] space-y-2 w-72 pointer-events-none"></div>



    <script>
        const ALL_MEMBERS = <?= json_encode($members, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const ALL_INSTALLMENTS = <?= json_encode($installments) ?>;
    </script>

    <script src="../../../assets/js/members/manage-members.js"></script>
    <script src="<?= ASSETS_URL ?>js/global.js"></script>
    <script>
        const GYM_NAME = <?= json_encode($gymName) ?>;
    </script>
</body>

</html>