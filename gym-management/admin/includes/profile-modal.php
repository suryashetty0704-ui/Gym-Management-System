<?php
require_once __DIR__ . "../../../config/database.php";

$admin = [];
$initials = 'A';
$displayName = 'Admin';

if (!empty($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT id, name, email, phone, photo FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

if (!empty($admin['name'])) {
    $displayName = trim($admin['name']);
}

$nameParts  = explode(' ', $displayName, 2);
$firstName  = $nameParts[0] ?? '';
$lastName   = $nameParts[1] ?? '';
$initials   = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
$adminEmail = $admin['email'] ?? '';
$adminPhone = $admin['phone'] ?? '';
?>

<style>
    /* ═══════════════════════════════════════════
   TOKENS
═══════════════════════════════════════════ */
    :root {
        --pm-accent: #6d28d9;
        --pm-accent-mid: #7c3aed;
        --pm-accent-lt: #8b5cf6;
        --pm-surface: #ffffff;
        --pm-bg: #f8f7ff;
        --pm-border: #e8e3f8;
        --pm-border-lt: #f0ecff;
        --pm-text: #18103a;
        --pm-text-2: #4b4478;
        --pm-muted: #8b83b0;
        --pm-success: #059669;
        --pm-err: #dc2626;
        --pm-warn: #d97706;
        --pm-radius: 12px;
        --pm-radius-lg: 20px;
        --pm-shadow: 0 24px 64px -8px rgba(109, 40, 217, .16), 0 4px 20px -4px rgba(0, 0, 0, .08);
        --pm-trans: all .18s cubic-bezier(.4, 0, .2, 1);
    }

    /* ═══════════════════════════════════════════
   BACKDROP
═══════════════════════════════════════════ */
    #profileModal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(12, 6, 32, .52);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        opacity: 0;
        pointer-events: none;
        transition: opacity .22s ease;
    }

    #profileModal.pm-open {
        opacity: 1;
        pointer-events: all;
    }

    /* ═══════════════════════════════════════════
   CARD
═══════════════════════════════════════════ */
    .pm-card {
        width: 100%;
        max-width: 480px;
        background: var(--pm-surface);
        border-radius: var(--pm-radius-lg);
        box-shadow: var(--pm-shadow);
        overflow: hidden;
        transform: translateY(20px) scale(.98);
        transition: transform .3s cubic-bezier(.34, 1.36, .64, 1);
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 32px);
    }

    #profileModal.pm-open .pm-card {
        transform: translateY(0) scale(1);
    }

    /* ═══════════════════════════════════════════
   HEADER BAND
═══════════════════════════════════════════ */
    .pm-header {
        position: relative;
        background: linear-gradient(130deg, #3b1fa3 0%, #6d28d9 48%, #9333ea 100%);
        padding: 24px 24px 52px;
        flex-shrink: 0;
    }

    .pm-header::after {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 80% at 10% 60%, rgba(255, 255, 255, .06) 0%, transparent 70%),
            radial-gradient(ellipse 40% 50% at 90% 10%, rgba(255, 255, 255, .05) 0%, transparent 60%);
        pointer-events: none;
    }

    .pm-header-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        position: relative;
        z-index: 1;
    }

    .pm-header-title {
        font-size: .95rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: -.01em;
        line-height: 1.3;
    }

    .pm-header-sub {
        font-size: .74rem;
        color: rgba(255, 255, 255, .62);
        margin-top: 2px;
    }

    .pm-close {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .2);
        color: rgba(255, 255, 255, .85);
        font-size: .75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--pm-trans);
        flex-shrink: 0;
        margin-left: 8px;
    }

    .pm-close:hover {
        background: rgba(255, 255, 255, .26);
        color: #fff;
    }

    /* ═══════════════════════════════════════════
   AVATAR — img-based like add-member.php
═══════════════════════════════════════════ */
    .pm-avatar-wrap {
        position: absolute;
        bottom: -44px;
        left: 24px;
        z-index: 2;
    }

    .pm-avatar-shell {
        position: relative;
        width: 88px;
        height: 88px;
    }

    /* White ring */
    .pm-avatar-ring {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        padding: 3px;
        background: #ffffff;
        box-shadow:
            0 4px 20px rgba(0, 0, 0, 0.20),
            0 0 0 1px rgba(109, 40, 217, 0.10);
    }

    /* Clickable img circle — exactly like add-member */
    .pm-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        cursor: pointer;
        display: block;
        border: 2px solid #e5e7eb;
        transition: border-color .18s;
    }

    .pm-avatar-ring:hover .pm-avatar-img {
        border-color: #7c3aed;
    }

    /* Camera hover overlay */
    .pm-cam {
        position: absolute;
        inset: 3px;
        /* match ring padding */
        background: rgba(124, 58, 237, 0.50);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        opacity: 0;
        transition: opacity .2s;
        font-size: .6rem;
        color: #fff;
        font-weight: 600;
        border-radius: 50%;
        cursor: pointer;
        pointer-events: none;
    }

    .pm-cam i {
        font-size: .9rem;
    }

    .pm-avatar-ring:hover .pm-cam {
        opacity: 1;
    }

    /* Online dot — top-left of shell */
    /* .pm-online-dot {
        position: absolute;
        top: 6px;
        left: 6px;
        width: 13px;
        height: 13px;
        background: #10b981;
        border-radius: 50%;
        border: 2.5px solid #fff;
        z-index: 4;
    } */

    /* Edit pen button — bottom-right */
    .pm-avatar-edit-btn {
        position: absolute;
        bottom: 4px;
        right: 0px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #7c3aed;
        border: 2.5px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 5;
        box-shadow: 0 2px 8px rgba(109, 40, 217, 0.40);
        transition: background .18s, transform .18s;
    }

    .pm-avatar-edit-btn i {
        font-size: .58rem;
        color: #fff;
        line-height: 1;
    }

    .pm-avatar-shell:hover .pm-avatar-edit-btn {
        background: #6d28d9;
        transform: scale(1.10);
    }

    /* Upload progress */
    .pm-upload-progress {
        position: absolute;
        inset: 3px;
        border-radius: 50%;
        background: rgba(109, 40, 217, .72);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .7rem;
        font-weight: 700;
        opacity: 0;
        transition: opacity .2s;
        z-index: 6;
    }

    .pm-upload-progress.active {
        opacity: 1;
    }

    /* Legacy — always hidden */
    #pmInitialsText {
        display: none !important;
    }

    /* ═══════════════════════════════════════════
   SCROLLABLE BODY
═══════════════════════════════════════════ */
    .pm-body {
        padding: 56px 24px 8px;
        overflow-y: auto;
        flex: 1;
        scrollbar-width: thin;
        scrollbar-color: #d8b4fe #f5f3ff;
    }

    .pm-body::-webkit-scrollbar {
        width: 4px;
    }

    .pm-body::-webkit-scrollbar-thumb {
        background: #d8b4fe;
        border-radius: 4px;
    }

    /* ═══════════════════════════════════════════
   TABS
═══════════════════════════════════════════ */
    .pm-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        background: #f3f0ff;
        border-radius: 10px;
        padding: 3px;
        margin-bottom: 20px;
        border: 1px solid var(--pm-border-lt);
    }

    .pm-tab {
        padding: 8px 12px;
        font-size: .8rem;
        font-weight: 600;
        color: var(--pm-muted);
        border-radius: 8px;
        border: none;
        background: transparent;
        cursor: pointer;
        transition: var(--pm-trans);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: inherit;
        letter-spacing: -.01em;
        white-space: nowrap;
    }

    .pm-tab i {
        font-size: .75rem;
    }

    .pm-tab.active {
        background: var(--pm-surface);
        color: var(--pm-accent);
        box-shadow: 0 1px 6px rgba(109, 40, 217, .13), 0 0 0 1px rgba(109, 40, 217, .08);
    }

    .pm-panel {
        display: none;
    }

    .pm-panel.active {
        display: block;
    }

    /* ═══════════════════════════════════════════
   FIELD SYSTEM
═══════════════════════════════════════════ */
    .pm-field {
        margin-bottom: 14px;
    }

    .pm-field:last-child {
        margin-bottom: 0;
    }

    .pm-label {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: .72rem;
        font-weight: 700;
        color: var(--pm-text-2);
        margin-bottom: 5px;
        letter-spacing: .04em;
    }

    .pm-label i {
        color: var(--pm-accent-lt);
        font-size: .7rem;
    }

    .pm-input-wrap {
        position: relative;
    }

    .pm-input {
        width: 100%;
        padding: 9px 13px 9px 36px;
        font-size: .855rem;
        color: var(--pm-text);
        background: var(--pm-bg);
        border: 1.5px solid var(--pm-border);
        border-radius: var(--pm-radius);
        outline: none;
        transition: var(--pm-trans);
        font-family: inherit;
        box-sizing: border-box;
        line-height: 1.4;
    }

    .pm-input::placeholder {
        color: var(--pm-muted);
        font-size: .83rem;
    }

    .pm-input:hover {
        border-color: #c4b5fd;
        background: #fff;
    }

    .pm-input:focus {
        background: #fff;
        border-color: var(--pm-accent-mid);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, .1);
    }

    .pm-input.pm-invalid {
        border-color: var(--pm-err) !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, .1) !important;
    }

    .pm-input-wrap .pm-ico {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #b197fc;
        font-size: .75rem;
        pointer-events: none;
        transition: color .18s;
    }

    .pm-input:focus~.pm-ico,
    .pm-input-wrap:focus-within .pm-ico {
        color: var(--pm-accent-mid);
    }

    .pm-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .pm-err-msg {
        font-size: .7rem;
        color: var(--pm-err);
        margin-top: 4px;
        display: none;
    }

    .pm-err-msg.visible {
        display: block;
    }

    /* ═══════════════════════════════════════════
   DIVIDER
═══════════════════════════════════════════ */
    .pm-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 16px 0;
        color: var(--pm-muted);
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .pm-divider::before,
    .pm-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--pm-border);
    }

    /* ═══════════════════════════════════════════
   PASSWORD STRENGTH
═══════════════════════════════════════════ */
    .pm-strength-wrap {
        margin-top: 7px;
    }

    .pm-strength {
        display: flex;
        gap: 4px;
    }

    .pm-strength-bar {
        flex: 1;
        height: 3px;
        border-radius: 3px;
        background: #e9e3ff;
        transition: background .3s ease;
    }

    .pm-strength-bar.weak {
        background: #ef4444;
    }

    .pm-strength-bar.fair {
        background: #f59e0b;
    }

    .pm-strength-bar.strong {
        background: var(--pm-success);
    }

    .pm-strength-label {
        font-size: .71rem;
        color: var(--pm-muted);
        margin-top: 4px;
        font-weight: 500;
    }

    /* ═══════════════════════════════════════════
   SPINNER
═══════════════════════════════════════════ */
    .pm-spinner {
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255, 255, 255, .4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: pm-spin .6s linear infinite;
        display: none;
    }

    @keyframes pm-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .pm-btn.loading .pm-spinner {
        display: inline-block;
    }

    .pm-btn.loading .pm-btn-label {
        display: none;
    }

    /* ═══════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════ */
    .pm-footer {
        padding: 14px 24px 20px;
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        border-top: 1px solid #f3f0ff;
        flex-shrink: 0;
        background: #fdfcff;
    }

    .pm-btn {
        padding: 9px 18px;
        font-size: .82rem;
        font-weight: 600;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: var(--pm-trans);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
        letter-spacing: -.01em;
        white-space: nowrap;
    }

    .pm-btn i {
        font-size: .75rem;
    }

    .pm-btn-ghost {
        background: #f3f0ff;
        color: var(--pm-text-2);
        border: 1.5px solid var(--pm-border);
    }

    .pm-btn-ghost:hover {
        background: #ede9fe;
        color: var(--pm-accent);
        border-color: #c4b5fd;
    }

    .pm-btn-primary {
        background: linear-gradient(130deg, #5b21b6, #7c3aed 55%, #9333ea);
        color: #fff;
        box-shadow: 0 3px 12px rgba(109, 40, 217, .32);
        border: 1px solid rgba(255, 255, 255, .12);
        min-width: 120px;
        justify-content: center;
    }

    .pm-btn-primary:hover {
        box-shadow: 0 5px 18px rgba(109, 40, 217, .42);
        transform: translateY(-1px);
        filter: brightness(1.06);
    }

    .pm-btn-primary:active {
        transform: translateY(0);
    }

    .pm-btn-primary:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
        filter: none;
    }

    /* ═══════════════════════════════════════════
   TOAST
═══════════════════════════════════════════ */
    #pmToastArea {
        position: fixed;
        top: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        pointer-events: none;
    }

    .pm-toast {
        pointer-events: auto;
        background: #000;
        color: #fff;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 500;
        min-width: 260px;
        max-width: 380px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
        animation: pmToastIn 0.35s ease forwards;
    }

    .pm-toast.success {
        border: 1px solid #22c55e;
    }

    .pm-toast.error {
        border: 1px solid #ef4444;
    }

    @keyframes pmToastIn {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* ═══════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════ */
    @media (max-width: 520px) {
        .pm-card {
            max-width: 100%;
            border-radius: 16px;
        }

        .pm-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .pm-body {
            padding: 54px 18px 8px;
        }

        .pm-footer {
            padding: 12px 18px 18px;
        }

        .pm-header {
            padding: 20px 18px 48px;
        }

        .pm-avatar-wrap {
            left: 18px;
            bottom: -42px;
        }
    }
</style>

<!-- ════════════════════════════════════
     MODAL HTML
════════════════════════════════════ -->
<div id="profileModal" role="dialog" aria-modal="true" aria-labelledby="pmTitle">
    <div class="pm-card">

        <!-- Header -->
        <div class="pm-header">
            <div class="pm-header-row">
                <div>
                    <p id="pmTitle" class="pm-header-title">My Profile</p>
                    <p class="pm-header-sub">Manage account details &amp; security</p>
                </div>
                <button class="pm-close" onclick="pmClose()" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- ── Avatar ── -->
            <div class="pm-avatar-wrap">
                <div class="pm-avatar-shell">

                    <div class="pm-avatar-ring" onclick="document.getElementById('pmPhotoInput').click()" style="cursor:pointer;position:relative;">

                        <!-- Profile image — exactly like add-member.php -->
                        <img id="pmAvatarImg"
                            src="<?= !empty($admin['photo'])
                                        ? ASSETS_URL . ltrim($admin['photo'], '/')
                                        : ASSETS_URL . 'avatar.png' ?>"
                            onerror="this.onerror=null;this.src='<?= ASSETS_URL ?>avatar.png'"
                            class="pm-avatar-img"
                            title="Change photo"
                            alt="Profile photo">

                        <!-- Camera hover overlay -->
                        <div class="pm-cam">
                            <i class="fas fa-camera"></i>
                            <span>Change</span>
                        </div>

                        <!-- Upload progress spinner -->
                        <div class="pm-upload-progress" id="pmUploadProgress">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>

                    </div>

                    <!-- Online dot -->
                    <span class="pm-online-dot"></span>

                    <!-- Edit pen button (bottom-right) -->
                    <div class="pm-avatar-edit-btn">
                        <i class="fas fa-pen"></i>
                    </div>

                    <!-- Legacy span — always hidden -->
                    <span id="pmInitialsText"></span>

                </div>

                <input type="file" id="pmPhotoInput" accept="image/*" hidden>
            </div>
            <!-- ── /Avatar ── -->
        </div>
        <!-- /Header -->

        <!-- Body -->
        <div class="pm-body">

            <!-- Tabs -->
            <div class="pm-tabs" role="tablist">
                <button class="pm-tab active" onclick="pmTab('profile',this)"
                    role="tab" aria-selected="true">
                    <i class="fas fa-user"></i> Profile
                </button>
                <button class="pm-tab" onclick="pmTab('security',this)"
                    role="tab" aria-selected="false">
                    <i class="fas fa-shield-alt"></i> Security
                </button>
            </div>

            <!-- ── Profile Tab ── -->
            <div class="pm-panel active" id="pmTabProfile">

                <div class="pm-row">
                    <div class="pm-field">
                        <label class="pm-label"><i class="fas fa-user"></i> First Name</label>
                        <div class="pm-input-wrap">
                            <input class="pm-input" type="text" id="pmFirstName"
                                placeholder="First name"
                                value="<?= htmlspecialchars($firstName) ?>"
                                oninput="pmClearErr(this)">
                            <i class="fas fa-user pm-ico"></i>
                        </div>
                        <p class="pm-err-msg" id="pmFirstNameErr">First name is required.</p>
                    </div>
                    <div class="pm-field">
                        <label class="pm-label"><i class="fas fa-user"></i> Last Name</label>
                        <div class="pm-input-wrap">
                            <input class="pm-input" type="text" id="pmLastName"
                                placeholder="Last name"
                                value="<?= htmlspecialchars($lastName) ?>">
                            <i class="fas fa-user pm-ico"></i>
                        </div>
                    </div>
                </div>

                <div class="pm-field">
                    <label class="pm-label"><i class="fas fa-envelope"></i> Email Address</label>
                    <div class="pm-input-wrap">
                        <input class="pm-input" type="email" id="pmEmail"
                            placeholder="you@example.com"
                            value="<?= htmlspecialchars($adminEmail) ?>"
                            oninput="pmClearErr(this)">
                        <i class="fas fa-envelope pm-ico"></i>
                    </div>
                    <p class="pm-err-msg" id="pmEmailErr">A valid email is required.</p>
                </div>

                <div class="pm-field">
                    <label class="pm-label"><i class="fas fa-phone"></i> Phone Number</label>
                    <div class="pm-input-wrap">
                        <input class="pm-input" type="tel" id="pmPhone"
                            placeholder="+91 98765 43210"
                            value="<?= htmlspecialchars($adminPhone) ?>">
                        <i class="fas fa-phone pm-ico"></i>
                    </div>
                </div>

            </div>
            <!-- /Profile Tab -->

            <!-- ── Security Tab ── -->
            <div class="pm-panel" id="pmTabSecurity">

                <div class="pm-field">
                    <label class="pm-label"><i class="fas fa-key"></i> Current Password</label>
                    <div class="pm-input-wrap">
                        <input class="pm-input" type="password" id="pmOldPass"
                            placeholder="Enter current password"
                            oninput="pmClearErr(this)">
                        <i class="fas fa-key pm-ico"></i>
                    </div>
                    <p class="pm-err-msg" id="pmOldPassErr">Current password is required.</p>
                </div>

                <div class="pm-divider">New Password</div>

                <div class="pm-field">
                    <label class="pm-label"><i class="fas fa-lock"></i> New Password</label>
                    <div class="pm-input-wrap">
                        <input class="pm-input" type="password" id="pmNewPass"
                            placeholder="Min. 8 characters"
                            oninput="pmStrength(this.value); pmClearErr(this)">
                        <i class="fas fa-lock pm-ico"></i>
                    </div>
                    <div class="pm-strength-wrap">
                        <div class="pm-strength">
                            <div class="pm-strength-bar" id="psb1"></div>
                            <div class="pm-strength-bar" id="psb2"></div>
                            <div class="pm-strength-bar" id="psb3"></div>
                            <div class="pm-strength-bar" id="psb4"></div>
                        </div>
                        <p class="pm-strength-label" id="pmStrLabel">Enter a password to check strength</p>
                    </div>
                    <p class="pm-err-msg" id="pmNewPassErr">Password must be at least 8 characters.</p>
                </div>

                <div class="pm-field">
                    <label class="pm-label"><i class="fas fa-lock"></i> Confirm New Password</label>
                    <div class="pm-input-wrap">
                        <input class="pm-input" type="password" id="pmConfPass"
                            placeholder="Repeat new password"
                            oninput="pmClearErr(this)">
                        <i class="fas fa-lock pm-ico"></i>
                    </div>
                    <p class="pm-err-msg" id="pmConfPassErr">Passwords do not match.</p>
                </div>

            </div>
            <!-- /Security Tab -->

        </div><!-- /pm-body -->

        <!-- Footer -->
        <div class="pm-footer">
            <button class="pm-btn pm-btn-ghost" onclick="pmClose()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button class="pm-btn pm-btn-primary" id="pmSaveBtn" onclick="pmSave()">
                <span class="pm-btn-label">
                    <i class="fas fa-save"></i> Save Changes
                </span>
                <span class="pm-spinner"></span>
            </button>
        </div>

    </div>
</div>

<div id="pmToastArea"></div>

<script>
    window.BASE_URL = "<?= BASE_URL ?>";
</script>

<script>
    (function() {

        var BASE = window.BASE_URL;

        /* ══════════════════════════════════════════
           OPEN / CLOSE
        ══════════════════════════════════════════ */
        window.pmOpen = function() {
            document.getElementById('profileModal').classList.add('pm-open');
            document.body.style.overflow = 'hidden';
        };
        window.pmClose = function() {
            document.getElementById('profileModal').classList.remove('pm-open');
            document.body.style.overflow = '';
            pmResetErrors();
        };

        /* Backdrop click */
        document.getElementById('profileModal').addEventListener('click', function(e) {
            if (e.target === this) pmClose();
        });

        /* Escape key */
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') pmClose();
        });

        /* ══════════════════════════════════════════
           TABS
        ══════════════════════════════════════════ */
        window.pmTab = function(name, btn) {
            document.querySelectorAll('.pm-panel').forEach(function(p) {
                p.classList.remove('active');
            });
            document.querySelectorAll('.pm-tab').forEach(function(t) {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            document.getElementById('pmTab' + name.charAt(0).toUpperCase() + name.slice(1)).classList.add('active');
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');
            pmResetErrors();
        };

        function pmActiveTab() {
            var panel = document.querySelector('.pm-panel.active');
            return panel ? panel.id.replace('pmTab', '').toLowerCase() : 'profile';
        }

        /* ══════════════════════════════════════════
           VALIDATION HELPERS
        ══════════════════════════════════════════ */
        function showErr(inputId, errId, msg) {
            var el = document.getElementById(inputId);
            var em = document.getElementById(errId);
            if (el) el.classList.add('pm-invalid');
            if (em) {
                em.textContent = msg;
                em.classList.add('visible');
            }
        }

        function pmResetErrors() {
            document.querySelectorAll('.pm-input').forEach(function(i) {
                i.classList.remove('pm-invalid');
            });
            document.querySelectorAll('.pm-err-msg').forEach(function(e) {
                e.classList.remove('visible');
            });
        }

        window.pmClearErr = function(el) {
            el.classList.remove('pm-invalid');
            var wrap = el.closest('.pm-field');
            if (wrap) {
                var em = wrap.querySelector('.pm-err-msg');
                if (em) em.classList.remove('visible');
            }
        };

        /* ══════════════════════════════════════════
           PASSWORD STRENGTH
        ══════════════════════════════════════════ */
        window.pmStrength = function(v) {
            var bars = ['psb1', 'psb2', 'psb3', 'psb4'];
            var lbl = document.getElementById('pmStrLabel');
            bars.forEach(function(id) {
                document.getElementById(id).className = 'pm-strength-bar';
            });
            if (!v) {
                lbl.textContent = 'Enter a password to check strength';
                lbl.style.color = '';
                return;
            }
            var score = 0;
            if (v.length >= 6) score = 1;
            if (v.length >= 8 && /[A-Z]/.test(v) && /[0-9]/.test(v)) score = 2;
            if (v.length >= 10 && /[A-Z]/.test(v) && /[0-9]/.test(v) && /[^a-zA-Z0-9]/.test(v)) score = 3;
            var map = [{
                    n: 1,
                    c: 'weak',
                    t: 'Weak',
                    col: '#ef4444'
                },
                {
                    n: 2,
                    c: 'fair',
                    t: 'Fair',
                    col: '#f59e0b'
                },
                {
                    n: 4,
                    c: 'strong',
                    t: 'Strong ',
                    col: '#059669'
                }
            ];
            var m = map[score] || map[0];
            for (var i = 0; i < m.n; i++) document.getElementById(bars[i]).classList.add(m.c);
            lbl.textContent = m.t;
            lbl.style.color = m.col;
        };

        /* ══════════════════════════════════════════
           AVATAR PREVIEW + UPLOAD
        ══════════════════════════════════════════ */
        document.getElementById('pmPhotoInput').addEventListener('change', function() {
            var file = this.files[0];
            if (!file) return;

            /* Local preview — set img src directly, exactly like add-member.php */
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('pmAvatarImg').src = e.target.result;
            };
            reader.readAsDataURL(file);

            /* Upload to server */
            var prog = document.getElementById('pmUploadProgress');
            prog.classList.add('active');
            var fd = new FormData();
            fd.append('photo', file);

            fetch(BASE + 'admin/actions/update-profile.php?action=photo', {
                    method: 'POST',
                    body: fd
                })
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    prog.classList.remove('active');
                    if (d.status === 'success') {
                        pmShowToast('Profile photo updated!', 'success');
                    } else {
                        pmShowToast(d.message || 'Photo upload failed.', 'error');
                    }
                })
                .catch(function() {
                    prog.classList.remove('active');
                    pmShowToast('Upload failed. Please try again.', 'error');
                });
        });

        /* ══════════════════════════════════════════
           TOAST
        ══════════════════════════════════════════ */
        window.pmShowToast = function(msg, type) {
            type = type || 'success';
            var t = document.createElement('div');
            t.className = 'pm-toast ' + type;
            t.textContent = msg;
            document.getElementById('pmToastArea').appendChild(t);
            setTimeout(function() {
                t.style.transition = 'all 0.3s ease';
                t.style.opacity = '0';
                t.style.transform = 'translateY(-10px) scale(0.95)';
                setTimeout(function() {
                    t.remove();
                }, 300);
            }, 2500);
        };

        /* ══════════════════════════════════════════
           UI SYNC (header name / initials)
        ══════════════════════════════════════════ */
        function pmUpdateHeaderUI(fullName, inits) {
            var hBtn = document.getElementById('userMenuBtn');
            if (hBtn) hBtn.textContent = inits;
            var hName = document.querySelector('[data-pm-name]');
            if (hName) hName.textContent = fullName;
            document.getElementById('pmInitialsText').textContent = inits;
        }

        /* ══════════════════════════════════════════
           SAVE — PROFILE
        ══════════════════════════════════════════ */
        function pmSaveProfile() {
            var fn = document.getElementById('pmFirstName').value.trim();
            var ln = document.getElementById('pmLastName').value.trim();
            var email = document.getElementById('pmEmail').value.trim();
            var phone = document.getElementById('pmPhone').value.trim();
            var valid = true;

            if (!fn) {
                showErr('pmFirstName', 'pmFirstNameErr', 'First name is required.');
                valid = false;
            }
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showErr('pmEmail', 'pmEmailErr', 'A valid email address is required.');
                valid = false;
            }
            if (!valid) return;

            var btn = document.getElementById('pmSaveBtn');
            btn.classList.add('loading');
            btn.disabled = true;

            var fullName = [fn, ln].filter(Boolean).join(' ');
            var inits = ((fn[0] || '') + (ln[0] || '')).toUpperCase();

            fetch(BASE + 'admin/actions/update-profile.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'profile',
                        first_name: fn,
                        last_name: ln,
                        email: email,
                        phone: phone
                    })
                })
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                    if (d.status === 'success') {
                        pmUpdateHeaderUI(fullName, inits);
                        pmClose();
                        setTimeout(function() {
                            pmShowToast('Profile updated successfully!', 'success');
                        }, 220);
                    } else {
                        pmShowToast(d.message || 'Update failed. Please try again.', 'error');
                    }
                })
                .catch(function() {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                    pmShowToast('Network error. Please try again.', 'error');
                });
        }

        /* ══════════════════════════════════════════
           SAVE — SECURITY (PASSWORD)
        ══════════════════════════════════════════ */
        function pmSaveSecurity() {
            var oldPass = document.getElementById('pmOldPass').value;
            var newPass = document.getElementById('pmNewPass').value;
            var confPass = document.getElementById('pmConfPass').value;
            var valid = true;

            if (!oldPass) {
                showErr('pmOldPass', 'pmOldPassErr', 'Current password is required.');
                valid = false;
            }
            if (!newPass || newPass.length < 8) {
                showErr('pmNewPass', 'pmNewPassErr', 'Password must be at least 8 characters.');
                valid = false;
            }
            if (newPass !== confPass) {
                showErr('pmConfPass', 'pmConfPassErr', 'Passwords do not match.');
                valid = false;
            }
            if (!valid) return;

            var btn = document.getElementById('pmSaveBtn');
            btn.classList.add('loading');
            btn.disabled = true;

            fetch(BASE + 'admin/actions/update-profile.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'password',
                        old_password: oldPass,
                        new_password: newPass
                    })
                })
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                    if (d.status === 'success') {
                        document.getElementById('pmOldPass').value = '';
                        document.getElementById('pmNewPass').value = '';
                        document.getElementById('pmConfPass').value = '';
                        pmStrength('');
                        pmClose();
                        setTimeout(function() {
                            pmShowToast('Password changed successfully!', 'success');
                        }, 220);
                    } else {
                        pmShowToast(d.message || 'Password update failed.', 'error');
                    }
                })
                .catch(function() {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                    pmShowToast('Network error. Please try again.', 'error');
                });
        }

        /* ══════════════════════════════════════════
           SAVE DISPATCHER
        ══════════════════════════════════════════ */
        window.pmSave = function() {
            pmResetErrors();
            if (pmActiveTab() === 'security') {
                pmSaveSecurity();
            } else {
                pmSaveProfile();
            }
        };

        /* ══════════════════════════════════════════
           WIRE "MY PROFILE" BUTTON
        ══════════════════════════════════════════ */
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('myProfileBtn');
            if (!btn) return;
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var dropdown = document.getElementById('userDropdown');
                if (dropdown) dropdown.classList.add('hidden');
                if (typeof pmOpen === 'function') pmOpen();
            });
        });

    })();
</script>