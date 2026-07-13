 const MAX_FEATURES = 5;
        let deleteId = null;
        let hideTimer = null;
        const tooltip = document.getElementById("globalTooltip");
        const tooltipIn = document.getElementById("globalTooltipInner");

        /* ── Toast ── */
        function showToast(message, type = "success") {
            const area = document.getElementById("toastArea");
            if (!area) return;
            const t = document.createElement("div");
            t.className = `toast-item ${type}`;
            t.textContent = message;
            area.appendChild(t);
            setTimeout(() => {
                t.style.transition = "all 0.3s ease";
                t.style.opacity = "0";
                t.style.transform = "translateY(-10px) scale(0.95)";
                setTimeout(() => t.remove(), 300);
            }, 2500);
        }

        /* ── Duration label ── */
        function durationLabel(days) {
            days = parseInt(days, 10);
            if (!days || isNaN(days)) return "N/A";
            if (days >= 365 && days % 365 === 0) return `${days / 365} Year${days / 365 > 1 ? "s" : ""}`;
            if (days >= 30 && days % 30 === 0) return `${days / 30} Month${days / 30 > 1 ? "s" : ""}`;
            return `${days} Day${days > 1 ? "s" : ""}`;
        }

        /* ── English only ── */
        function toEnglishOnly(str) {
            return String(str ?? "")
                .replace(/[^A-Za-z0-9 .,\-&\/()%+]/g, " ")
                .replace(/\s+/g, " ")
                .trim();
        }

        /* ── XSS guard ── */
        function escHtml(str) {
            return String(str ?? "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;");
        }

        /* ── Modal helpers ── */
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.remove("hidden");
                el.classList.add("flex");
            }
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add("hidden");
                el.classList.remove("flex");
            }
        }

        /* ── Service icon ── */
        function serviceIcon(type) {
            if (!type) return "fa-layer-group";
            const t = type.toLowerCase();
            if (t.includes("zumba")) return "fa-music";
            if (t.includes("yoga")) return "fa-spa";
            if (t.includes("swimming")) return "fa-person-swimming";
            if (t.includes("training")) return "fa-dumbbell";
            return "fa-layer-group";
        }

        /* ── Service badge color ── */
        function serviceBadgeColor(type) {
            if (!type) return "bg-slate-100 text-slate-600";
            const t = type.toLowerCase();
            if (t.includes("zumba")) return "bg-pink-100 text-pink-700";
            if (t.includes("yoga")) return "bg-green-100 text-green-700";
            if (t.includes("swimming")) return "bg-blue-100 text-blue-700";
            if (t.includes("training")) return "bg-orange-100 text-orange-700";
            return "bg-violet-100 text-violet-700";
        }

        /* ── Parse features from description (same as membership) ── */
        function parseFeatures(description, duration, serviceType) {
            if (!description || !description.trim()) {
                return []; // ❌ no default features
            }

            const raw = description
                .split(/,|\n/)
                .map(f => toEnglishOnly(f))
                .filter(f => f.length > 1);

            return raw;
        }

        /* ── Global tooltip (fixed position) ── */
        function showTooltip(triggerEl, extraFeatures) {
            clearTimeout(hideTimer);
            tooltipIn.innerHTML = extraFeatures.map(f => `
                <div class="tooltip-feature-row">
                    <i class="fa-solid fa-check"></i>
                    <span>${escHtml(f)}</span>
                </div>
            `).join("");

            tooltip.style.opacity = "0";
            tooltip.classList.add("visible");

            const r = triggerEl.getBoundingClientRect();
            const tw = tooltip.offsetWidth || 200;
            const th = tooltip.offsetHeight || 80;
            let left = r.left;
            let top = r.top - th - 10;

            if (left + tw > window.innerWidth - 8) left = window.innerWidth - tw - 8;
            if (left < 8) left = 8;
            if (top < 8) top = r.bottom + 10;

            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
            tooltip.style.opacity = "";
        }

        function hideTooltip() {
            hideTimer = setTimeout(() => tooltip.classList.remove("visible"), 120);
        }

        if (tooltip) {
            tooltip.addEventListener("mouseenter", () => clearTimeout(hideTimer));
            tooltip.addEventListener("mouseleave", hideTooltip);
        }

        /* ── Create plan card (same structure as membership) ── */
        function createPlanCard(plan) {
            const card = document.createElement("div");
            card.className = "plan-card";

            const serviceType = plan.service_type || "Service";
            const duration = durationLabel(plan.duration_days);
            const price = plan.price ? Number(plan.price).toLocaleString("en-IN") : "0";
            const badgeColor = serviceBadgeColor(serviceType);
            const icon = serviceIcon(serviceType);
            const allFeatures = parseFeatures(plan.description, duration, serviceType);
            const shown = allFeatures.slice(0, MAX_FEATURES);
            const extraFeatures = allFeatures.slice(MAX_FEATURES);

            const featuresHTML = shown.map(f => `
                <div class="feature-row">
                    <i class="fa-solid fa-check"></i>
                    <span>${escHtml(f)}</span>
                </div>
            `).join("");

            const moreHTML = extraFeatures.length > 0 ?
                `<span class="feature-more js-more-trigger">
                       <i class="fa-solid fa-chevron-up" style="font-size:9px;"></i>
                       + ${extraFeatures.length} more feature${extraFeatures.length > 1 ? "s" : ""}...
                   </span>` :
                "";

            card.innerHTML = `
               

                <div class="plan-name-title">${escHtml(toEnglishOnly(plan.plan_name || "Unnamed Plan"))}</div>

                <div class="price-block">
                    <span class="price-sym">&#8377;</span>
                    <span class="price-num">${escHtml(price)}</span>
                    <span class="price-period">/ ${escHtml(duration.toLowerCase())}</span>
                </div>

                <div class="features-list">
                    ${featuresHTML}
                    ${moreHTML}
                </div>

                <div class="plan-btns">
                    <button class="editBtn btn-edit" type="button">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                        Edit
                    </button>
                    <button class="deleteBtn btn-delete" type="button">
                        <i class="fa-solid fa-trash text-xs"></i>
                        Delete
                    </button>
                </div>
            `;

            /* Tooltip */
            const moreTrigger = card.querySelector(".js-more-trigger");
            if (moreTrigger && extraFeatures.length > 0) {
                moreTrigger.addEventListener("mouseenter", () => showTooltip(moreTrigger, extraFeatures));
                moreTrigger.addEventListener("mouseleave", hideTooltip);
            }

            /* Edit */
            const editBtn = card.querySelector(".editBtn");
            if (editBtn) {
                editBtn.addEventListener("click", () => {
                    const fields = {
                        edit_id: plan.id ?? "",
                        edit_name: plan.plan_name ?? "",
                        edit_price: plan.price ?? "",
                        edit_duration: plan.duration_days ?? "",
                        edit_description: plan.description ?? "",
                        edit_service_type: plan.service_type ?? ""
                    };
                    Object.entries(fields).forEach(([id, val]) => {
                        const el = document.getElementById(id);
                        if (el) el.value = val;
                    });
                    openModal("editModal");
                });
            }

            /* Delete */
            const deleteBtn = card.querySelector(".deleteBtn");
            if (deleteBtn) {
                deleteBtn.addEventListener("click", () => {
                    deleteId = plan.id;
                    openModal("deleteModal");
                });
            }

            return card;
        }

        /* ── Load plans ── */
        async function loadPlans() {
            try {
                const res = await fetch("../../actions/services/get-services.php");
                if (!res.ok) throw new Error(`HTTP error: ${res.status}`);
                let plans;
                try {
                    plans = await res.json();
                } catch {
                    showToast("Failed to load plans. Invalid response.", "error");
                    return;
                }
                if (!Array.isArray(plans)) {
                    showToast("Unexpected data from server.", "error");
                    return;
                }

                const container = document.getElementById("plansContainer");
                const emptyState = document.getElementById("emptyState");
                const planCount = document.getElementById("planCount");
                if (!container) return;
                container.innerHTML = "";
                if (planCount) planCount.textContent = `${plans.length} Plans`;
                if (emptyState) emptyState.classList.toggle("hidden", plans.length > 0);
                plans.forEach(plan => {
                    try {
                        container.appendChild(createPlanCard(plan));
                    } catch (err) {
                        console.error("Error rendering plan card:", plan, err);
                    }
                });
            } catch (err) {
                console.error("loadPlans error:", err);
                showToast("Could not load plans. Check your connection.", "error");
            }
        }

        loadPlans();

        /* ── Create plan ── */
        const planForm = document.getElementById("planForm");
        if (planForm) {
            planForm.addEventListener("submit", async e => {
                e.preventDefault();
                try {
                    const res = await fetch("../../actions/services/add-service.php", {
                        method: "POST",
                        body: new FormData(planForm)
                    });
                    const r = await res.json();
                    showToast(r.message, r.status ? "success" : "error");
                    if (r.status) {
                        planForm.reset();
                        loadPlans();
                    }
                } catch {
                    showToast("Failed to create plan.", "error");
                }
            });
        }

        /* ── Edit plan ── */
        const editForm = document.getElementById("editForm");
        if (editForm) {
            editForm.addEventListener("submit", async e => {
                e.preventDefault();
                try {
                    const g = id => {
                        const el = document.getElementById(id);
                        return el ? el.value : "";
                    };
                    const fd = new FormData();
                    fd.append("id", g("edit_id"));
                    fd.append("plan_name", g("edit_name"));
                    fd.append("price", g("edit_price"));
                    fd.append("duration_days", g("edit_duration"));
                    fd.append("description", g("edit_description"));
                    fd.append("service_type", g("edit_service_type"));
                    const res = await fetch("../../actions/services/update-service.php", {
                        method: "POST",
                        body: fd
                    });
                    const r = await res.json();
                    showToast(r.message, r.status ? "success" : "error");
                    if (r.status) {
                        closeModal("editModal");
                        loadPlans();
                    }
                } catch {
                    showToast("Failed to update plan.", "error");
                }
            });
        }

        /* ── Delete confirm ── */
        const confirmDeleteBtn = document.getElementById("confirmDelete");
        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener("click", async () => {
                if (!deleteId) return;
                try {
                    const fd = new FormData();
                    fd.append("id", deleteId);
                    const res = await fetch("../../actions/services/delete-service.php", {
                        method: "POST",
                        body: fd
                    });
                    const r = await res.json();
                    showToast(r.message, r.status ? "success" : "error");
                    closeModal("deleteModal");
                    deleteId = null;
                    loadPlans();
                } catch {
                    showToast("Failed to delete plan.", "error");
                }
            });
        }

        const cancelDeleteBtn = document.getElementById("cancelDelete");
        if (cancelDeleteBtn) cancelDeleteBtn.addEventListener("click", () => {
            closeModal("deleteModal");
            deleteId = null;
        });

        const closeModalBtn = document.getElementById("closeModal");
        const closeModalBtn2 = document.getElementById("closeModalBtn");
        if (closeModalBtn) closeModalBtn.addEventListener("click", () => closeModal("editModal"));
        if (closeModalBtn2) closeModalBtn2.addEventListener("click", () => closeModal("editModal"));