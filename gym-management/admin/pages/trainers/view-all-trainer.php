<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

$page_name = "trainers";

$stmt = $pdo->query("
    SELECT
        s.id,
        s.staff_name,
        s.phone,
        s.specialization,
        s.experience_year,
        s.status,
        COUNT(m.id) as total_members
    FROM staff s
    LEFT JOIN members m ON m.trainer_id = s.id
    WHERE s.role = 'Trainer'
    GROUP BY s.id
    ORDER BY s.id DESC
");
$trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Distinct specializations for filter */
$allSpecs = [];
foreach ($trainers as $t) {
    foreach (explode(',', $t['specialization'] ?? '') as $sp) {
        $sp = trim($sp);
        if ($sp) $allSpecs[$sp] = true;
    }
}
ksort($allSpecs);
$specList = array_keys($allSpecs);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Trainer List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
    <link rel="stylesheet" href="../../../assets/css/trainers/view-all-trainers.css">
</head>

<body class="bg-slate-50">

    <!-- ================================
     TOAST (page-load)
================================ -->
    <?php
    $toast      = $_GET['toast'] ?? '';
    $toastMsg   = '';
    $toastColor = 'bg-green-600';
    $toastIcon  = 'fa-circle-check';
    if ($toast === 'updated') {
        $toastMsg = 'Trainer updated successfully!';
    }
    if ($toast === 'deleted') {
        $toastMsg = 'Trainer deleted.';
        $toastColor = 'bg-red-500';
        $toastIcon = 'fa-trash';
    }
    ?>
    <?php if ($toastMsg): ?>
        <script>
            document.addEventListener("DOMContentLoaded", () => {

                showAjaxToast(
                    "<?= $toastMsg ?>",
                    "<?= ($toastColor === 'bg-red-500') ? 'error' : 'success' ?>"
                );

                // URL clean
                if (window.history.replaceState) {
                    const cleanUrl = window.location.pathname + window.location.search
                        .replace(/[?&]toast=[^&]*/g, '')
                        .replace(/^&/, '?')
                        .replace(/\?$/, '');
                    window.history.replaceState(null, '', cleanUrl);
                }

            });
        </script>
    <?php endif; ?>

    <!--  NEW TOAST AREA -->
    <div id="toastArea"></div>

    <!-- ================================
     LAYOUT
================================ -->
    <div class="flex h-screen overflow-hidden">
        <?php require_once("../../includes/sidebar.php"); ?>
        <div class="flex-1 flex flex-col w-full overflow-hidden">
            <?php require_once("../../includes/header.php"); ?>
            <main class="flex-1 flex justify-center pt-2 px-3 sm:px-4 pb-4 overflow-y-auto overflow-x-hidden">
                <div class="w-full max-w-6xl">

                    <!-- CARD -->
                    <div class="bg-white border rounded-xl shadow-sm p-4">

                        <!-- Card Header -->
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="font-semibold flex items-center gap-2">
                                <i class="fa-solid fa-user-tie text-purple-600"></i>
                                Trainer Management
                            </h2>
                        </div>

                        <!-- FILTERS -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">

                            <!-- Search -->
                            <div class="relative">
                                <input type="text" id="searchInput" placeholder="Search name / phone…"
                                    class="border pl-8 pr-3 py-1.5 rounded text-sm w-48 focus:ring-2 focus:ring-purple-400 outline-none">
                                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-gray-400 text-xs"></i>
                            </div>

                            <!-- Specialization filter -->
                            <select id="filterSpec" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Specializations</option>
                                <?php foreach ($specList as $sp): ?>
                                    <option value="<?= htmlspecialchars($sp) ?>"><?= htmlspecialchars($sp) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status filter -->
                            <select id="filterStatus" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Blocked">Blocked</option>
                            </select>

                            <!-- Reset -->
                            <button onclick="resetFilters()"
                                class="text-xs text-gray-500 hover:text-purple-600 border px-3 py-1.5 rounded">
                                <i class="fa-solid fa-rotate-left mr-1"></i>Reset
                            </button>

                            <!-- Per page + count -->
                            <div class="ml-auto flex items-center gap-2 text-xs text-gray-500">
                                <span>Show</span>
                                <select id="perPageSelect" class="border px-2 py-1 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                    <option value="10">10</option>
                                    <option value="20" selected>20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">All</option>
                                </select>
                                <span id="rowCount" class="text-gray-400"></span>
                            </div>
                        </div>

                        <!-- SCROLLABLE TABLE -->
                        <div id="tableWrapper">
                            <table class="w-full text-sm" id="trainerTable">
                                <thead class="bg-purple-600 text-white">
                                    <tr>
                                        <th class="px-3 py-2 text-left whitespace-nowrap">Sl.No</th>
                                        <th class="px-3 py-2 text-left cursor-pointer select-none whitespace-nowrap" onclick="sortTable(0)">
                                            ID <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 cursor-pointer select-none whitespace-nowrap" onclick="sortTable(1)">
                                            Trainer Name <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 whitespace-nowrap">Phone</th>
                                        <th class="text-left px-2 cursor-pointer select-none whitespace-nowrap" onclick="sortTable(3)">
                                            Experience <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 whitespace-nowrap">Specialization</th>
                                        <th class="text-left px-2 cursor-pointer select-none whitespace-nowrap" onclick="sortTable(5)">
                                            Members <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 whitespace-nowrap">Status</th>
                                        <th class="text-left px-2 whitespace-nowrap">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody"></tbody>
                            </table>

                            <div id="noResults" class="hidden text-center py-10 text-gray-400 text-sm">
                                <i class="fa-solid fa-user-slash text-2xl mb-2 block"></i>
                                No trainers match your filters.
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
                <h2 class="text-lg font-semibold text-white">Edit Trainer</h2>
                <button onclick="closeEditModal()" class="text-white hover:text-purple-200">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-6 space-y-6">
                <input type="hidden" id="edit_id">

                <div class="grid grid-cols-2 gap-6">
                    <!-- LEFT -->
                    <div class="space-y-4">
                        <h3 class="font-semibold text-gray-700 border-b pb-1">Basic Information</h3>
                        <div>
                            <label class="text-xs text-gray-600">Trainer Name *</label>
                            <input type="text" id="e_name" maxlength="100"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none"
                                placeholder="Enter trainer name">
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Phone</label>
                            <input type="text" id="e_phone" maxlength="15"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none"
                                placeholder="e.g. 9876543210">
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="space-y-4">
                        <h3 class="font-semibold text-gray-700 border-b pb-1">Professional Details</h3>
                        <div>
                            <label class="text-xs text-gray-600">Experience (years)</label>
                            <input type="number" id="e_exp" min="0"
                                class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none"
                                placeholder="e.g. 5">
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Status</label>
                            <div class="flex items-center gap-4 mt-1 text-sm">
                                <label><input type="radio" name="e_status" id="editStatusActive" value="Active"> Active</label>
                                <label><input type="radio" name="e_status" id="editStatusInactive" value="Blocked">Blocked</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-600">Specialization <span class="text-gray-400">(comma-separated)</span></label>
                    <textarea id="e_spec" maxlength="300" rows="2"
                        class="w-full border px-3 py-2 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none resize-none"
                        placeholder="e.g. Cardio, Strength, Yoga"></textarea>
                </div>

                <div class="flex justify-end gap-3 border-t pt-4">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">Cancel</button>
                    <button id="saveEditBtn"
                        class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded text-sm shadow">
                        Update Trainer
                    </button>
                </div>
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
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Delete Trainer?</h3>
            <p class="text-sm text-gray-500 mb-5">
                Are you sure you want to delete
                <span id="deleteTrainerName" class="font-semibold text-gray-800"></span>?
                This cannot be undone.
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


    <!-- ================================
     SPECIALIZATION MODAL
================================ -->
    <div id="specModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-sm rounded-xl shadow-xl p-6">
            <div class="bg-purple-700 -mx-6 -mt-6 px-6 py-4 rounded-t-xl flex items-center justify-between mb-4">
                <h2 class="text-white font-semibold text-sm">All Specializations</h2>
                <button onclick="closeSpecModal()" class="text-white hover:text-purple-200">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div id="specContent" class="flex flex-wrap gap-2"></div>
        </div>
    </div>


    <!-- ================================
     JAVASCRIPT
================================ -->
    <script>
        /* ── Inject PHP data ── */
        const ALL_TRAINERS = <?= json_encode($trainers, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="../../../assets/js/staff/trainers.js"></script>
    <script src="<?= ASSETS_URL ?>js/global.js"></script>
</body>

</html>