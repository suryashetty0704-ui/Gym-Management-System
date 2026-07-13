<?php
require_once("../../../middleware/auth.php");
$page_name = "Add-Plans-Page";
$displayName = $_SESSION['admin_name'] ?? "Admin";

$names = explode(" ", $displayName);
$initials = "";
foreach ($names as $name) {
    $initials .= strtoupper($name[0]);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Plans</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
    <link rel="stylesheet" href="../../../assets/css/membership-plan/add-plan.css">
</head>

<body class="bg-slate-50 overflow-hidden">

    <!-- Single global tooltip rendered at body level -->
    <div id="globalTooltip">
        <div id="globalTooltipInner"></div>
    </div>

    <div class="flex h-screen overflow-hidden">

        <?php require_once("../../includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col overflow-hidden">

            <?php require_once("../../includes/header.php"); ?>
            <?php require_once("../../includes/plans-tabnav.php"); ?>

            <div id="toastArea"></div>

            <main class="flex-1 p-5 overflow-y-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full items-start">

                    <!-- LEFT — CREATE PLAN FORM -->
                    <!-- <div class="lg:col-span-4">
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                            <div class="bg-violet-600 px-5 py-3.5 flex items-center gap-2.5">
                                <span class="w-7 h-7 bg-white/20 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-layer-group text-white text-sm"></i>
                                </span>
                                <span class="font-semibold text-white text-sm">Create New Plan</span>
                            </div>

                            <form id="planForm" class="p-5 space-y-4">

                                <div>
                                    <label class="block text-xs font-medium  mb-1">Plan Name *</label>
                                    <input type="text" name="plan_name" placeholder="e.g. Premium Fitness Plan"
                                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm transition" required>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium  mb-1">Duration (days) *</label>
                                        <input type="number" name="duration_days" placeholder="e.g. 30"
                                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm transition" required min="1">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium  mb-1">Price (&#8377;) *</label>
                                        <input type="number" name="price" placeholder="e.g. 1500"
                                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm transition" required min="0">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium  mb-1">
                                        Features
                                        <span class="text-slate-400 font-normal ml-1">(comma separated)</span>
                                    </label>
                                    <textarea name="description" rows="3"
                                        placeholder="e.g. Full gym access, Trainer support, Diet plan, Locker service"
                                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm resize-none transition"></textarea>
                                </div>

                                <button type="submit"
                                    class="w-full bg-violet-600 hover:bg-violet-700 active:scale-95 text-white py-2.5 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 transition-all">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                    Create Plan
                                </button>

                            </form>
                        </div>
                    </div> -->

                    <!-- RIGHT — PLAN CARDS GRID -->
                  <div class="lg:col-span-12 max-w-6xl mx-auto w-full">



                        <div id="plansContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4"></div>

                        <div id="emptyState" class="hidden text-center py-16 text-slate-400">
                            <i class="fa-solid fa-layer-group text-4xl mb-3 text-slate-200 block"></i>
                            <p class="text-sm font-medium">No plans yet</p>
                            <p class="text-xs mt-1">Create your first membership plan above</p>
                        </div>

                    </div>

                </div>
            </main>

        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden">

            <div class="bg-violet-700 flex items-center justify-between px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-pen text-white text-xs"></i>
                    </span>
                    <h2 class="font-semibold text-white text-sm">Edit Plan</h2>
                </div>
                <button id="closeModal"
                    class="w-7 h-7 rounded-lg hover:bg-white/20 flex items-center justify-center text-white/80 transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form id="editForm" class="p-5 space-y-4">
                <input type="hidden" id="edit_id">

                <div>
                    <label class="block text-xs font-medium  mb-1">Plan Name</label>
                    <input type="text" id="edit_name"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 transition">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium  mb-1">Price (&#8377;)</label>
                        <input type="number" id="edit_price"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-medium  mb-1">Duration (days)</label>
                        <input type="number" id="edit_duration"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium  mb-1">
                        Features
                        <span class="text-slate-400 font-normal ml-1">(comma separated)</span>
                    </label>
                    <textarea id="edit_description" rows="3"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 resize-none transition"
                        placeholder="e.g. Full gym access, Trainer support, Diet plan"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" id="closeModalBtn"
                        class="px-4 py-2 text-sm font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-semibold bg-violet-600 hover:bg-violet-700 text-white rounded-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div id="deleteModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6 text-center">
            <div class="w-12 h-12 bg-red-50 border border-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-trash-can text-red-500 text-lg"></i>
            </div>
            <h2 class="font-bold text-slate-700 mb-1 text-base">Delete Plan?</h2>
            <p class="text-sm  mb-5">This action cannot be undone. Members linked to this plan may be affected.</p>
            <div class="flex justify-center gap-3">
                <button id="cancelDelete"
                    class="px-5 py-2 text-sm font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button id="confirmDelete"
                    class="px-5 py-2 text-sm font-semibold bg-red-500 hover:bg-red-600 text-white rounded-lg transition">
                    Delete
                </button>
            </div>
        </div>
    </div>
    <!-- CREATE PLAN MODAL -->
    <div id="createModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md mx-4 overflow-hidden">

            <div class="bg-violet-600 flex items-center justify-between px-5 py-4">
                <h2 class="font-semibold text-white text-sm">Create Plan</h2>
                <button id="closeCreateModal" class="text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="planForm" class="p-5 space-y-4">

                <div>
                    <label class="block text-xs font-medium  mb-1">Plan Name *</label>
                    <input type="text" name="plan_name" placeholder="e.g. Premium Fitness Plan"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm transition" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium  mb-1">Duration (days) *</label>
                        <input type="number" name="duration_days" placeholder="e.g. 30"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm transition" required min="1">
                    </div>
                    <div>
                        <label class="block text-xs font-medium  mb-1">Price (&#8377;) *</label>
                        <input type="number" name="price" placeholder="e.g. 1500"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm transition" required min="0">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium  mb-1">
                        Features
                        <span class="text-slate-400 font-normal ml-1">(comma separated)</span>
                    </label>
                    <textarea name="description" rows="3"
                        placeholder="e.g. Full gym access, Trainer support, Diet plan, Locker service"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm resize-y transition"></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-violet-600 hover:bg-violet-700 active:scale-95 text-white py-2.5 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 transition-all">
                    <i class="fa-solid fa-plus text-xs"></i>
                    Create Plan
                </button>

            </form>
        </div>
    </div>
    <script src="../../../assets/js/membership/plans.js"></script>

    <script src="<?= ASSETS_URL ?>js/global.js"></script>

</body>

</html>