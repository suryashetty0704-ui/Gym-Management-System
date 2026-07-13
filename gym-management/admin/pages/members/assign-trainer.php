<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

$page_name = "assign-trainer";

/* TRAINERS */
$trainers = $pdo->query("
SELECT id, staff_name 
FROM staff 
WHERE role='Trainer' AND status='Active'
")->fetchAll(PDO::FETCH_ASSOC);

/* UNASSIGNED MEMBERS */
$members = $pdo->query("
SELECT id, member_name 
FROM members 
WHERE trainer_id IS NULL
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Assign Trainer</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-slate-100">

    <div class="flex min-h-screen">

        <?php require_once("../../includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col">

            <?php require_once("../../includes/header.php"); ?>

            <main class="p-6">

                <div class="bg-white rounded-xl shadow border overflow-hidden">

                    <!-- HEADER -->
                    <div class="flex justify-between items-center p-4 border-b">
                        <h2 class="font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-user-plus text-green-600"></i>
                            Assign Trainer to Members
                        </h2>
                    </div>

                    <!-- FORM -->
                    <form method="POST" action="../../actions/members/assign-trainer.php">

                        <div class="p-4 border-b flex gap-2">

                            <select name="trainer_id" id="trainerSelect"
                                class="border px-3 py-2 rounded text-sm">

                                <option value="">Select Trainer</option>

                                <?php foreach ($trainers as $t): ?>
                                    <option value="<?= $t['id'] ?>">
                                        <?= htmlspecialchars($t['staff_name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                            <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                                Assign Selected
                            </button>

                        </div>

                        <!-- TABLE -->
                        <div class="overflow-auto max-h-[500px]">

                            <table class="w-full text-sm">

                                <thead class="bg-gray-100 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-2">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th class="px-4 py-2">Member Name</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if (count($members) > 0): ?>
                                        <?php foreach ($members as $m): ?>

                                            <tr class="border-b hover:bg-gray-50">
                                                <td class="px-4 py-2">
                                                    <input type="checkbox" name="member_ids[]" value="<?= $m['id'] ?>">
                                                </td>
                                                <td class="px-4 py-2">
                                                    <?= htmlspecialchars($m['member_name']) ?>
                                                </td>
                                            </tr>

                                        <?php endforeach; ?>
                                    <?php else: ?>

                                        <tr>
                                            <td colspan="2" class="text-center py-4 text-gray-500">
                                                All members already assigned
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </form>

                </div>

            </main>
        </div>
    </div>

    <script src="../../../assets/js/members/assign-trainer.js"></script>

    <script src="<?= ASSETS_URL ?>js/global.js"></script>

</body>

</html>