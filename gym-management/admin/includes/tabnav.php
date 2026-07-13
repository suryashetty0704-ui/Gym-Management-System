<?php

$page_name = $page_name ?? "";

$tabs = [
    [
        'key'   => 'add-member',
        'icon'  => 'fa-user-plus',
        'label' => 'Add Member',
        'href'  => BASE_URL . 'admin/pages/members/add-member.php',
    ],
    [
        'key'   => 'manage-members',
        'icon'  => 'fa-users',
        'label' => 'Members',
        'href'  => BASE_URL . 'admin/pages/members/manage-members.php',
    ],
    [
        'key'   => 'add-payment',
        'icon'  => 'fa-credit-card',
        'label' => 'Payments',
        'href'  => BASE_URL . 'admin/pages/payments/add-payment.php',
    ],
];

?>

<div class="flex items-end gap-2 overflow-x-auto no-scrollbar">

    <?php foreach ($tabs as $tab):

        $is_active = ($page_name === $tab['key']);

        $active_cls = $is_active
            ? 'text-purple-600 font-semibold'
            : 'text-gray-600 hover:text-gray-900';
    ?>

        <button
            onclick="window.location.href='<?= $tab['href'] ?>'"
            class="flex flex-col items-center justify-center px-3 py-2 text-[0.75rem] font-medium transition-all <?= $active_cls ?>">

            <!-- ICON (UPAR) -->
            <i class="fas <?= $tab['icon'] ?> text-sm mb-1"></i>

            <!-- LABEL (NEECHE) -->
            <span><?= $tab['label'] ?></span>

        </button>

    <?php endforeach; ?>

</div>