<?php

$page_name = $page_name ?? "";

$tabs = [
    [
        'key'   => 'Add-Plans-Page',
        'icon'  => 'fa-chart-line',
        'label' => 'Membership Plans',
        'href'  => BASE_URL . 'admin/pages/membership/add-plan.php',
    ],
    [
        'key'   => 'Extra-Plans-Page',
        'icon'  => 'fa-box',
        'label' => 'Services Plans',
        'href'  => BASE_URL . 'admin/pages/membership/extra-services.php',
    ],


];

?>

<!--  INVENTORY TAB NAV -->
<div class="flex bg-white  items-center gap-2 overflow-x-auto no-scrollbar">

    <?php foreach ($tabs as $tab):

        $is_active = ($page_name === $tab['key']);

        $active_cls = $is_active
            ? 'border-purple-600 text-purple-600'
            : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300';
    ?>

        <button
            onclick="window.location.href='<?= $tab['href'] ?>'"
            class="px-3 py-2 text-[0.75rem] font-medium
                   border-b-2 whitespace-nowrap transition-all
                   <?= $active_cls ?>">

            <i class="fas <?= $tab['icon'] ?> mr-1"></i>
            <?= $tab['label'] ?>

        </button>

    <?php endforeach; ?>
    <button id="openCreateModal"
        class="px-3 py-2 text-[0.75rem] font-medium
                    whitespace-nowrap transition-all" >
        <i class=" fa-solid fa-plus"></i>
        Add Plan
    </button>
</div>