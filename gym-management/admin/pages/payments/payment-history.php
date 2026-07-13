<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

$page_name = "payments";

/* ================================
   FETCH ALL PAYMENTS
================================ */
$stmt = $pdo->query("
    SELECT 
        p.*,
        m.member_name,
        m.id AS member_id,
        mp.plan_name
    FROM payments p
    LEFT JOIN members m ON p.member_id = m.id
    LEFT JOIN membership_plans mp ON p.membership_plan_id = mp.id
    ORDER BY p.id DESC
");
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment History</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
    <link rel="stylesheet" href="../../../assets/css/payment/payment-history.css">
</head>

<body class="bg-slate-50">

    <div class="flex h-screen overflow-hidden">
        <?php require_once("../../includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col w-full overflow-hidden">
            <?php require_once("../../includes/header.php"); ?>
            <?php require_once("../../includes/payment-tabnav.php"); ?>

            <main class="flex-1 flex justify-center pt-2 px-3 sm:px-4 pb-4 overflow-y-auto overflow-x-hidden">
                <div class="w-full max-w-6xl">

                    <!-- CARD -->
                    <div class="bg-white border rounded-xl shadow-sm p-4">

                        <!-- CARD HEADER -->
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="font-semibold flex items-center gap-2">
                                <i class="fa-solid fa-credit-card text-purple-600"></i>
                                Payment History
                            </h2>
                            <!-- No Add button for history page — right side intentionally empty -->
                            <div></div>
                        </div>

                        <!-- FILTERS -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">

                            <!-- Search -->
                            <div class="relative">
                                <input type="text" id="searchInput" placeholder="Search member / plan…"
                                    class="border pl-8 pr-3 py-1.5 rounded text-sm w-48 focus:ring-2 focus:ring-purple-400 outline-none">
                                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-gray-400 text-xs"></i>
                            </div>

                            <!-- Filter by Plan -->
                            <select id="filterPlan" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Plans</option>
                                <?php
                                $plans = array_unique(array_filter(array_column($payments, 'plan_name')));
                                sort($plans);
                                foreach ($plans as $plan):
                                ?>
                                    <option value="<?= htmlspecialchars($plan) ?>"><?= htmlspecialchars($plan) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select id="filterStatus" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Status</option>
                                <option value="paid">Paid</option>
                                <option value="pending">Pending</option>
                            </select>

                            <!-- Payment Method -->
                            <select id="filterMethod" class="border px-3 py-1.5 rounded text-sm focus:ring-2 focus:ring-purple-400 outline-none">
                                <option value="">All Methods</option>
                                <option value="upi">UPI</option>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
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
                        <div id="tableWrapper" class="max-h-[350px] overflow-y-auto border rounded-lg">
                            <table class="w-full text-sm" id="productTable">
                                <thead class="bg-purple-600 text-white sticky top-0 z-10">
                                    <tr>
                                        <th class="px-3 py-2 text-left whitespace-nowrap">Sl.No</th>
                                        <th class="px-3 py-2 text-left whitespace-nowrap cursor-pointer select-none" onclick="sortTable(0)">
                                            Member ID <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap cursor-pointer select-none" onclick="sortTable(1)">
                                            Member <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap">Plan</th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap cursor-pointer select-none" onclick="sortTable(3)">
                                            Amount <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap cursor-pointer select-none" onclick="sortTable(4)">
                                            Discount <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap cursor-pointer select-none" onclick="sortTable(5)">
                                            Final ₹ <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap">Method</th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap">Status</th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap cursor-pointer select-none" onclick="sortTable(6)">
                                            Date <i class="fa-solid fa-sort text-purple-300 text-xs ml-1"></i>
                                        </th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap">Time</th>
                                        <th class="text-left px-2 py-2 whitespace-nowrap">Receipt</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody"></tbody>
                            </table>

                            <!-- Empty state -->
                            <div id="noResults" class="hidden text-center py-10 text-gray-400 text-sm">
                                <i class="fa-solid fa-receipt text-2xl mb-2 block"></i>
                                No payments match your filters.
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

    <!-- ALL DATA AS JSON -->
    <script>
        const ALL_PRODUCTS = <?= json_encode($payments, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const BASE_URL = '<?= BASE_URL ?>';
    </script>
    <script src="../../../assets/js/payment/payment-history.js"></script>

    <script src="<?= ASSETS_URL ?>js/global.js"></script>
</body>

</html>