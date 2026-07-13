<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");

$member_id = $_GET['member_id'] ?? 0;
$pdf = $_GET['pdf'] ?? "";

/* MEMBER NAME */
$stmt = $pdo->prepare("SELECT member_name FROM members WHERE id=?");
$stmt->execute([$member_id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

$name = $member['member_name'] ?? 'Member';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Success</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-6 rounded-xl shadow w-full max-w-2xl text-center">

        <!-- SUCCESS ICON -->
        <div class="text-green-600 text-5xl mb-3">✔</div>

        <h2 class="text-lg font-semibold mb-1">
            Payment Successful 🎉
        </h2>

        <p class="text-gray-500 text-sm mb-4">
            <?= htmlspecialchars($name) ?> ka payment successfully complete ho gaya
        </p>

        <!--  RECEIPT PREVIEW -->
        <?php if ($pdf): ?>
            <div class="border rounded mb-4 overflow-hidden">
                <iframe src="<?= $pdf ?>" class="w-full h-[400px]"></iframe>
            </div>

            <div class="flex justify-center gap-3">

                <a href="<?= $pdf ?>" target="_blank"
                    class="bg-purple-600 text-white px-4 py-2 rounded text-sm">
                    Download Receipt
                </a>

                <a href="<?= $pdf ?>" target="_blank"
                    class="bg-gray-200 px-4 py-2 rounded text-sm">
                    Open Full
                </a>

            </div>
        <?php endif; ?>

        <div class="mt-5">
            <a href="../../pages/members/add-member.php"
                class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                Go to Add Member Page
            </a>
        </div>

    </div>

</body>

</html>