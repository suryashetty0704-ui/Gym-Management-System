<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/app.php";
$gym_logo = "default-logo.png";

try {
    $stmt = $pdo->query("SELECT gym_logo FROM gym_settings LIMIT 1");
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data && !empty($data['gym_logo'])) {
        $gym_logo = $data['gym_logo'];
    }
} catch (Exception $e) {
}


$recycleCount = 0;

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM members WHERE is_deleted = 1");
    $recycleCount = $stmt->fetchColumn();
} catch (Exception $e) {
}
?>

<body>

    <aside id="sidebar"
        class="sidebar bg-white border-r border-gray-200 flex flex-col
h-screen w-64
transition-all duration-300
fixed lg:relative
z-40
lg:translate-x-0 -translate-x-full">

        <!-- HEADER -->
        <div class="border-b border-gray-200  flex-shrink-0">
            <div class="flex items-center gap-1">

                <!-- LOGO -->
                <img src="<?= ASSETS_URL ?>uploads/gym-settings/<?= !empty($gym_logo) ? $gym_logo : 'default-logo.png' ?>"
                    class="h-16 w-20 object-cover rounded-full">

                <!-- NAME -->
                <div class="leading-tight">
                    <div class="text-lg font-bold tracking-wide text-yellow-500">
                        INFINITY
                    </div>
                    <div class="text-xs tracking-[0.2em] text-yellow-400">
                        FITNESS DEN
                    </div>
                </div>
            </div>
        </div>

        <!-- NAV -->
        <nav class="flex-1 overflow-y-auto sidebar-nav px-2 py-0.5 flex flex-col">

            <!-- DASHBOARD -->
            <a href="<?= BASE_URL ?>admin/dashboard"
                class="nav-item w-full px-3 py-1 rounded-md flex items-center gap-2 text-[0.82rem] font-medium
        <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">

                <i class="fas fa-chart-line text-gray-600 text-xs"></i>
                <span class="sidebar-label">Dashboard</span>
            </a>

            <!-- MEMBERSHIP -->
            <div class="mt-1 border-t border-gray-200 pt-1">

                <p class="text-[0.72rem] font-semibold text-gray-500 px-3 mb-0.5 sidebar-label">
                    Plans Management
                </p>

                <div class="sidebar-dropdown " data-menu="plans">

                    <button class="dropdown-toggle nav-item w-full px-3 py-1 rounded-md flex items-center justify-between text-[0.82rem] font-medium">

                        <div class="flex items-center gap-2">
                            <i class="fas fa-id-card text-gray-600 text-xs"></i>
                            <span class="sidebar-label"> Plans</span>
                        </div>

                        <i class="fas fa-chevron-down text-[9px] dropdown-icon"></i>

                    </button>

                    <div class="dropdown-menu pl-7 mt-0.5 space-y-[2px] overflow-hidden max-h-0 transition-all duration-300">

                        <a href="<?= BASE_URL ?>admin/pages/membership/add-plan.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Membership Plans
                        </a>
                        <a href="<?= BASE_URL ?>admin/pages/membership/extra-services.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Services Plans
                        </a>

                        <!-- <a href="<?= BASE_URL ?>admin/pages/membership/assign-membership.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Membership Assign
                        </a> -->

                    </div>

                </div>

            </div>

            <!-- MEMBERS -->
            <div class="mt-1 border-t border-gray-200 pt-1">

                <p class="text-[0.72rem] font-semibold text-gray-500 px-3 mb-0.5 sidebar-label">
                    Members Management
                </p>

                <div class="sidebar-dropdown" data-menu="members">

                    <button class="dropdown-toggle nav-item w-full px-3 py-1 rounded-md flex items-center justify-between text-[0.82rem] font-medium">

                        <div class="flex items-center gap-2">
                            <i class="fas fa-users text-gray-600 text-xs"></i>
                            <span class="sidebar-label">Members</span>
                        </div>

                        <i class="fas fa-chevron-down text-[9px] dropdown-icon"></i>

                    </button>

                    <div class="dropdown-menu pl-7 mt-0.5 space-y-[2px] overflow-hidden max-h-0 transition-all duration-300">

                        <a href="<?= BASE_URL ?>admin/pages/members/add-member.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Add Member
                        </a>

                        <a href="<?= BASE_URL ?>admin/pages/members/manage-members.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            View All Members
                        </a>

                    </div>

                </div>

            </div>

            <!-- STAFF -->
            <div class="mt-1 border-t border-gray-200 pt-1">

                <p class="text-[0.72rem] font-semibold text-gray-500 px-3 mb-0.5 sidebar-label">
                    Trainers Management
                </p>

                <div class="sidebar-dropdown" data-menu="trainers">

                    <button class="dropdown-toggle nav-item w-full px-3 py-1 rounded-md flex items-center justify-between text-[0.82rem] font-medium">

                        <div class="flex items-center gap-2">
                            <i class="fas fa-dumbbell text-gray-600 text-xs"></i>
                            <span class="sidebar-label">Trainers</span>
                        </div>

                        <i class="fas fa-chevron-down text-[9px] dropdown-icon"></i>

                    </button>

                    <div class="dropdown-menu pl-7 mt-0.5 space-y-[2px] overflow-hidden max-h-0 transition-all duration-300">

                        <a href="<?= BASE_URL ?>admin/pages/trainers/add-trainer.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Add Trainer
                        </a>
                        <a href="<?= BASE_URL ?>admin/pages/trainers/view-all-trainer.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            View All Trainers
                        </a>

                    </div>

                </div>

            </div>

            <!-- PAYMENTS -->
            <div class="mt-1 border-t border-gray-200 pt-1">

                <p class="text-[0.72rem] font-semibold text-gray-500 px-3 mb-0.5 sidebar-label">
                    Payments Management
                </p>

                <div class="sidebar-dropdown" data-menu="payments">

                    <button class="dropdown-toggle nav-item w-full px-3 py-1 rounded-md flex items-center justify-between text-[0.82rem] font-medium">

                        <div class="flex items-center gap-2">
                            <i class="fas fa-credit-card text-gray-600 text-xs"></i>
                            <span class="sidebar-label">Payments</span>
                        </div>

                        <i class="fas fa-chevron-down text-[9px] dropdown-icon"></i>

                    </button>

                    <div class="dropdown-menu pl-7 mt-0.5 space-y-[2px] overflow-hidden max-h-0 transition-all duration-300">

                        <a href="<?= BASE_URL ?>admin/pages/payments/add-payment.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Add Payment
                        </a>

                        <a href="<?= BASE_URL ?>admin/pages/payments/payment-history.php"
                            class="block text-[0.75rem] py-[2px] hover:text-purple-600">
                            Payment History
                        </a>

                    </div>

                </div>

            </div>
        </nav>

    </aside>

    <script src="<?= ASSETS_URL ?>js/global.js"></script>

</body>