<?php
require_once("../config/app.php");

if (isset($_SESSION['admin_id'])) {
    header("Location: " . ADMIN_URL . "dashboard.php");
    exit;
    
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Gym ERP</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/toast.css">
</head>

<body class="font-sans bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-500 min-h-[100dvh] flex items-center justify-center p-4">

    <!-- TOAST -->
    <div id="toastContainer" class="fixed top-5 right-5 z-50 space-y-3"></div>

    <!-- MAIN CARD -->
    <div class="w-full max-w-[1050px] h-[550px] bg-white rounded-3xl shadow-2xl flex overflow-hidden">

        <!-- LEFT PANEL -->
        <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden">
            <img src="<?= ASSETS_URL ?>admin-login-img (2).jpg"
                class="absolute inset-0 w-full h-full object-cover">

            <div class="absolute inset-0 bg-black/30"></div>

            <div class="relative z-10 p-14 flex flex-col justify-center text-white h-full">
                <h1 class="text-4xl font-bold mb-6">
                    Software which fits your need perfectly
                </h1>

                <p class="text-sm mb-8 opacity-90">
                    Manage your entire gym system with ease and performance.
                </p>

                <div class="space-y-4 text-sm">
                    <div>✔ Member Management</div>
                    <div>✔ Billing System</div>
                    <div>✔ Trainer Control</div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="w-full lg:w-2/5 flex items-center justify-center p-6 sm:p-10">

            <div class="w-full max-w-md mx-auto">

                <h2 class="text-3xl font-bold mb-1">Welcome Back</h2>
                <p class="text-gray-500 text-sm mb-6">Login to access admin dashboard</p>

                <!--  OLD ERROR BOX REMOVED -->

                <form action="<?= BASE_URL ?>admin/login_process.php" method="POST" class="space-y-5">

                    <!-- Email -->
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-3 top-3.5 w-5 h-5 text-gray-400"></i>
                        <input type="email" name="email" required
                            placeholder="Email address"
                            class="w-full pl-10 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Password -->
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3 top-3.5 w-5 h-5 text-gray-400"></i>

                        <input type="password" id="password" name="password" required
                            placeholder="Password"
                            class="w-full pl-10 pr-10 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500">

                        <button type="button" id="togglePassword"
                            class="absolute right-3 top-3 text-gray-400">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full py-3 rounded-lg text-white font-semibold
bg-gradient-to-r from-purple-400 via-purple-500 to-purple-600">
                        LOGIN
                    </button>

                </form>

                

            </div>

        </div>

    </div>

    <script>
        lucide.createIcons();

        // Toggle password
        document.getElementById('togglePassword').addEventListener('click', () => {
            const p = document.getElementById('password');
            p.type = p.type === 'password' ? 'text' : 'password';
        });

        // Toast Function
        function showToast(msg, type = "error") {
            const colors = {
                error: "bg-red-500",
                success: "bg-green-500"
            };

            const toast = document.createElement("div");
            toast.className = `toast text-white px-4 py-3 rounded shadow ${colors[type]}`;
            toast.innerText = msg;

            document.getElementById("toastContainer").appendChild(toast);

            setTimeout(() => toast.remove(), 3000);
        }
    </script>

    <!--  TOAST TRIGGER -->
    <?php if (isset($_GET['error'])): ?>
        <script>
            window.onload = () => {
                showToast("Invalid email or password", "error");
            };
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <script>
            window.onload = () => {
                showToast("Login successful", "success");
            };
        </script>
    <?php endif; ?>

</body>

</html>