<?php
require_once("../../../middleware/auth.php");
require_once("../../../config/database.php");
$page_name = "add-trainer";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Trainer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/toast.css">
</head>

<body class="bg-slate-50">
    <div class="flex h-screen bg-gray-50">

        <?php require_once("../../includes/sidebar.php"); ?>

        <div class="flex-1 flex flex-col w-full overflow-hidden">

            <?php require_once("../../includes/header.php"); ?>

            <div id="toastArea"></div>

            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-3xl mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-6">

                    <h2 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-dumbbell text-purple-600"></i>
                        Add New Trainer
                    </h2>

                    <form id="trainerForm" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="md:col-span-2 flex justify-center">
                            <label class="cursor-pointer flex flex-col items-center gap-2">
                                <img id="profilePreview" src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                    class="w-24 h-24 rounded-full object-cover border-2 border-slate-200">
                                <span class="text-xs text-slate-500">Click to upload photo</span>
                                <input type="file" name="profile_image" id="profileInput" accept="image/*" class="hidden">
                            </label>
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Trainer Name *</label>
                            <input type="text" name="staff_name" required
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Phone *</label>
                            <input type="tel" name="phone" id="phoneInput" required maxlength="10"
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Email</label>
                            <input type="email" name="email"
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Specialization</label>
                            <input type="text" name="specialization" placeholder="Cardio, Yoga, Strength..."
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Experience (years)</label>
                            <input type="number" name="experience_year" min="0" value="0"
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Salary (₹)</label>
                            <input type="number" name="salary" min="0" step="0.01" value="0"
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Joining Date</label>
                            <input type="date" name="joining_date" value="<?= date('Y-m-d') ?>"
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-600">Password *</label>
                            <input type="password" name="password" required minlength="6"
                                class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-purple-500">
                        </div>

                        <div class="md:col-span-2 flex items-center gap-2">
                            <input type="checkbox" name="status" id="status" checked class="w-4 h-4 text-purple-600">
                            <label for="status" class="text-xs font-medium text-slate-600">Active</label>
                        </div>

                        <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                            <a href="view-all-trainer.php"
                                class="px-4 py-2 text-sm font-medium text-slate-600 border border-slate-300 rounded-lg hover:bg-slate-50">
                                Cancel
                            </a>
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                                <i class="fas fa-plus mr-1"></i> Add Trainer
                            </button>
                        </div>

                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        const profileInput = document.getElementById("profileInput");
        const profilePreview = document.getElementById("profilePreview");
        const phoneInput = document.getElementById("phoneInput");
        const trainerForm = document.getElementById("trainerForm");
        const toastArea = document.getElementById("toastArea");

        function showToast(message, type = "success") {
            const toast = document.createElement("div");
            toast.className = `toast-item ${type}`;
            toast.textContent = message;
            toastArea.appendChild(toast);
            setTimeout(() => toast.remove(), 2800);
        }

        profileInput.addEventListener("change", function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => profilePreview.src = e.target.result;
                reader.readAsDataURL(this.files[0]);
            }
        });

        phoneInput.addEventListener("input", function() {
            this.value = this.value.replace(/\D/g, "").slice(0, 10);
        });

        trainerForm.addEventListener("submit", async function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                const res = await fetch("../../actions/trainers/add-trainer-action.php", {
                    method: "POST",
                    body: formData,
                });
                const result = await res.json();
                showToast(result.message, result.status === "success" ? "success" : "error");

                if (result.status === "success") {
                    setTimeout(() => window.location.href = "view-all-trainer.php", 1000);
                }
            } catch (err) {
                showToast("Server error. Please try again.", "error");
            }
        });
    </script>
</body>

</html>
