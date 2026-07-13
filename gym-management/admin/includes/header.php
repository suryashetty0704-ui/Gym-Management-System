<?php
require_once __DIR__ . '/../../config/database.php';
/**
 * header.php — with integrated Global Search + JS Tooltip
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$displayName   = $_SESSION['admin_name'] ?? "Gym Owner";
$formattedRole = "Administrator";

/* ── Generate initials ──────────────────────────────────── */
$names    = explode(" ", $displayName);
$initials = "";
foreach ($names as $name) {
    if (!empty($name)) $initials .= strtoupper($name[0]);
}
$initials = substr($initials, 0, 2);

/* ── Fetch profile photo from DB ────────────────────────── */
$adminPhoto = null;
try {

    $adminId = $_SESSION['admin_id'] ?? 0;
    $stmt = $pdo->prepare("SELECT photo FROM admins WHERE id = ? LIMIT 1");
    $stmt->execute([$adminId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Only use the value if it's a non-empty string
    if (!empty($row['photo'])) {
        $adminPhoto = $row['photo']; // e.g. "uploads/avatars/abc.jpg"
    }
} catch (Exception $e) {
    // Silently fall back to initials / placeholder — never break the header
    $adminPhoto = null;
}

/*
 * Build the final avatar URL:
 *   • If a photo exists in DB  → BASE_URL + path from DB
 *   • Otherwise                → BASE_URL + default placeholder image
 */
$avatarUrl = !empty($adminPhoto)
    ? ASSETS_URL . ltrim($adminPhoto, '/')
    : ASSETS_URL . "uploads/admin/default.jpg";
?>
<!DOCTYPE html>
<!-- ↑ Remove this block if header.php is included inside a full page layout -->

<!-- ═══════════════════════════════════════════════════════
     GLOBAL SEARCH — SCOPED CSS
     ═══════════════════════════════════════════════════════ -->

<head>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/header.css">
</head>

<!-- ═══════════════════════════════════════════════════════
     HEADER
     ═══════════════════════════════════════════════════════ -->
<header class="bg-white border-b border-gray-200 px-1 h-[64px] flex justify-between relative z-40">

    <!-- LEFT: Tab nav -->
    <div class="flex items-end gap-4 flex-1 h-full">
        <?php include(__DIR__ . "/tabnav.php"); ?>
    </div>

<!--    
    <div class="hidden md:flex items-center mx-6 w-full max-w-sm">

      
        <div class="w-full relative" id="searchWrapper">

          
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2
                        focus-within:text-purple-500
                       transition pointer-events-none z-10"></i>

           
            <input
                id="globalSearchInput"
                type="text"
                autocomplete="off"
                spellcheck="false"
                placeholder="Search members, payments, staff…"
                class="w-full pl-10 pr-10 py-2.5 text-sm
           rounded-full border border-gray-200
           bg-white
           focus:bg-white active:bg-white
           hover:bg-white
           focus:border-purple-400
           focus:ring-2 focus:ring-purple-200
           outline-none transition-all duration-200 shadow-sm" />

            <button
                id="searchClearBtn"
                type="button"
                class="absolute right-3 top-1/2 -translate-y-1/2
                       text-gray-400 hover:text-gray-600
                       hidden transition"
                onclick="
                    document.getElementById('globalSearchInput').value='';
                    document.getElementById('globalSearchInput').dispatchEvent(new Event('input'));
                    document.getElementById('globalSearchInput').focus();
                ">
                <i class="fas fa-times-circle text-sm"></i>
            </button>

            
            <div
                id="globalSearchDropdown"
                class="hidden absolute top-[calc(100%+8px)] left-0 right-0
                       bg-white rounded-2xl shadow-xl shadow-gray-200/60
                       border border-gray-100 overflow-y-auto z-50"
                style="max-height: 420px;">
               
            </div>

        </div>

    </div> -->

    <!-- ── RIGHT: User menu ─────────────────────────────── -->
    <div class="flex items-center gap-3">

        <div class="relative flex items-center gap-2 pl-3 border-l border-gray-200 mr-3">

            <!-- Name + role (desktop) -->
            <div class="text-right hidden sm:block">

                <!--
                    UPDATED: removed .truncate-hover and data-full.
                    Now uses .js-tooltip + data-tooltip for the JS-powered tooltip.
                -->
                <p class="text-[0.85rem] font-semibold text-gray-900 truncate max-w-[130px] js-tooltip"
                    data-tooltip="<?= htmlspecialchars($displayName) ?>">
                    <?= htmlspecialchars($displayName) ?>
                </p>

                <p class="text-[0.75rem] text-gray-500 max-w-[130px] truncate js-tooltip"
                    data-tooltip="<?= htmlspecialchars($formattedRole) ?>">
                    <?= htmlspecialchars($formattedRole) ?>
                </p>

            </div>

            <!-- Avatar button -->
            <button id="userMenuBtn"
                class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center
                       text-white text-sm font-semibold select-none flex-shrink-0
                       ring-2 ring-white ring-offset-1 ring-offset-gray-100
                       focus:outline-none focus:ring-purple-400 transition"
                style="background: linear-gradient(135deg, #3b82f6, #8b5cf6);">

                <?php if ($adminPhoto): ?>
                    <!-- Profile image -->
                    <img
                        src="<?= htmlspecialchars($avatarUrl) ?>"
                        alt="<?= htmlspecialchars($displayName) ?>"
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                    <!-- Initials shown only if image fails to load -->
                    <span style="display:none; width:100%; height:100%;
                                 align-items:center; justify-content:center;">
                        <?= htmlspecialchars($initials) ?>
                    </span>
                <?php else: ?>
                    <!-- No photo in DB: show default placeholder, fallback to initials -->
                    <img
                        src="<?= htmlspecialchars($avatarUrl) ?>"
                        alt="Default avatar"
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                    <span style="display:none; width:100%; height:100%;
                                 align-items:center; justify-content:center;">
                        <?= htmlspecialchars($initials) ?>
                    </span>
                <?php endif; ?>

            </button>

            <!-- User dropdown -->
            <div id="userDropdown"
                class="absolute right-0 top-12 w-56 bg-white border border-gray-100
                       rounded-xl shadow-lg hidden z-50 overflow-hidden">

                <div class="px-4 py-3 border-b border-gray-100 sm:hidden">
                    <p class="text-sm font-semibold text-gray-900">
                        <?= htmlspecialchars($displayName) ?>
                    </p>
                    <p class="text-xs text-gray-500">
                        <?= htmlspecialchars($formattedRole) ?>
                    </p>
                </div>

                <div class="py-2 text-sm">
                    <a href="javascript:void(0)" id="myProfileBtn"
                        class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50">
                        <i class="fas fa-user text-gray-400 w-4"></i>
                        <span>My Profile</span>
                    </a>
                    <div class="border-t border-gray-100 my-2"></div>
                    <a href="<?= BASE_URL ?>admin/logout.php"
                        class="flex items-center gap-3 px-4 py-2 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt text-red-400 w-4"></i>
                        <span class="text-red-600">Logout</span>
                    </a>
                </div>

            </div>

        </div>

    </div>

</header>

<!-- ── Global Tooltip Element (appended once, reused for all .js-tooltip) ── -->
<div id="js-tooltip-global"></div>

<?php include(__DIR__ . "/profile-modal.php"); ?>

<!-- ═══════════════════════════════════════════════════════
     SCRIPTS
     ═══════════════════════════════════════════════════════ -->
<script>
    window.BASE_URL = "<?= BASE_URL ?>";
</script>

<!-- Admin dashboard JS (your existing file) -->
<script src="<?= ASSETS_URL ?>js/global.js"></script>

<!-- Global Search JS -->
<script src="<?= ASSETS_URL ?>js/global-search.js"></script>

<!-- Clear-button visibility toggle -->
<script src="<?= ASSETS_URL ?>js/header.js"></script>
<!-- ═══════════════════════════════════════════════════════
     JS TOOLTIP — production-ready, body-level, no libraries
     Works on any element with class="js-tooltip" and data-tooltip="..."
     ═══════════════════════════════════════════════════════ -->