// ── Element refs ──────────────────────────────────────────────
const planSelect = document.getElementById("planSelect");
const joinDate = document.getElementById("joinDate");
const expireDate = document.getElementById("expireDate");
const profilePhoto = document.getElementById("profile_photo");
const avatarPreview = document.getElementById("avatarPreview");
const memberForm = document.getElementById("memberForm");
const submitBtn = document.getElementById("submitBtn");
const toastArea = document.getElementById("toastArea");
const svcSearch = document.getElementById("svcSearch");
const noResult = document.getElementById("noResult");
const selectedChips = document.getElementById("selectedChips");
const selectedChipsWrap = document.getElementById("selectedChipsWrap");

// Step panes & nav
const step1Pane = document.getElementById("step1Pane");
const step2Pane = document.getElementById("step2Pane");
const nextBtn = document.getElementById("nextBtn");
// 🔒 Disable Next button initially
nextBtn.disabled = true;

// Step 1 required fields
const step1Fields = step1Pane.querySelectorAll("[required]");

// Check function
function checkStep1Valid() {
    let valid = true;

    step1Fields.forEach(field => {
        if (!field.value.trim()) {
            valid = false;
        }

        // pattern check (phone etc.)
        if (field.pattern) {
            const regex = new RegExp("^" + field.pattern + "$");
            if (field.value && !regex.test(field.value.trim())) {
                valid = false;
            }
        }
    });

    nextBtn.disabled = !valid;
}

// Live input check
step1Fields.forEach(field => {
    field.addEventListener("input", checkStep1Valid);
});

// Initial check
checkStep1Valid();
const backBtn = document.getElementById("backBtn");
const skipBtn = document.getElementById("skipBtn");

// Step bar elements
const stepDot1 = document.getElementById("stepDot1");
const stepDot2 = document.getElementById("stepDot2");
const stepLabel1 = document.getElementById("stepLabel1");
const stepLabel2 = document.getElementById("stepLabel2");

// ── Toast ─────────────────────────────────────────────────────
function showToast(msg, type = "info") {
    const t = document.createElement("div");
    t.className = `toast-item ${type}`;
    t.textContent = msg;
    toastArea.appendChild(t);
    setTimeout(() => {
        t.style.transition = "all 0.3s ease";
        t.style.opacity = "0";
        t.style.transform = "translateY(-10px) scale(0.95)";
        setTimeout(() => t.remove(), 300);
    }, 2500);
}

// ── Step switching ────────────────────────────────────────────
function highlightError(field) {
    field.style.borderColor = "#ef4444";
    field.style.boxShadow = "0 0 0 3px rgba(239,68,68,.08)";
    setTimeout(() => {
        field.style.borderColor = "";
        field.style.boxShadow = "";
    }, 2500);
}

function goToStep2() {
    // Manual validation for step-1 fields (form has novalidate)
    const requiredFields = step1Pane.querySelectorAll("[required]");
    let firstInvalid = null;
    let valid = true;

    requiredFields.forEach(field => {
        let fieldOk = true;

        // Empty check
        if (!field.value.trim()) {
            fieldOk = false;
        }

        // Pattern check (e.g. phone [0-9]{10})
        if (fieldOk && field.pattern) {
            const regex = new RegExp("^" + field.pattern + "$");
            if (!regex.test(field.value.trim())) {
                fieldOk = false;
            }
        }

        if (!fieldOk) {
            highlightError(field);
            if (!firstInvalid) firstInvalid = field;
            valid = false;
        }
    });

    // Also validate optional phone fields with pattern in step 1
    step1Pane.querySelectorAll("[pattern]:not([required])").forEach(field => {
        if (field.value.trim() !== "") {
            const regex = new RegExp("^" + field.pattern + "$");
            if (!regex.test(field.value.trim())) {
                highlightError(field);
                if (!firstInvalid) firstInvalid = field;
                valid = false;
            }
        }
    });

    if (!valid) {
        if (firstInvalid) firstInvalid.focus();
        showToast("Please fill all required fields correctly.", "error");
        return;
    }

    // Show step 2
    step1Pane.classList.add("hidden");
    step2Pane.classList.remove("hidden");

    // Update step bar — step 1 done (green check), step 2 active
    stepDot1.classList.remove("bg-violet-600", "text-white");
    stepDot1.classList.add("bg-violet-600", "text-white");
    stepDot1.innerHTML = '<i class="fa-solid fa-check" style="font-size:10px;"></i>';

    stepDot2.classList.remove("bg-slate-100", "text-slate-400");
    stepDot2.classList.add("bg-violet-600", "text-white");

    stepLabel2.classList.remove("text-slate-400", "font-medium");
    stepLabel2.classList.add("text-slate-700", "font-semibold");
}

function goToStep1() {
    step2Pane.classList.add("hidden");
    step1Pane.classList.remove("hidden");

    // Restore step bar
    stepDot1.classList.remove("bg-green-500");
    stepDot1.classList.add("bg-violet-600", "text-white");
    stepDot1.textContent = "1";

    stepDot2.classList.remove("bg-violet-600", "text-white");
    stepDot2.classList.add("bg-slate-100", "text-slate-400");

    stepLabel2.classList.remove("text-slate-700", "font-semibold");
    stepLabel2.classList.add("text-slate-400", "font-medium");
}

nextBtn.addEventListener("click", function () {
    if (nextBtn.disabled) return; // block click
    goToStep2();
});
backBtn.addEventListener("click", goToStep1);

// ── Default join date ─────────────────────────────────────────
joinDate.value = new Date().toISOString().split('T')[0];

// ── Phone input — numeric only ────────────────────────────────
["phone", "emergency_contact"].forEach(n => {
    document.querySelector(`[name='${n}']`)?.addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });
});

// ── Avatar preview ────────────────────────────────────────────
profilePhoto.addEventListener("change", e => {
    const f = e.target.files[0];
    if (f) {
        const r = new FileReader();
        r.onload = e => avatarPreview.src = e.target.result;
        r.readAsDataURL(f);
    }
});

// ── Expiry date calculation ───────────────────────────────────
function calcExpiry() {
    const opt = planSelect.options[planSelect.selectedIndex];
    const days = opt?.getAttribute("data-days");
    if (!days || !joinDate.value) return;
    const d = new Date(joinDate.value);
    d.setDate(d.getDate() + parseInt(days));
    expireDate.value = d.toISOString().split('T')[0];
}
planSelect.addEventListener("change", calcExpiry);
joinDate.addEventListener("change", calcExpiry);
window.addEventListener("load", calcExpiry);

// ── View More / Less ──────────────────────────────────────────
const INITIAL_VISIBLE = 6;
const viewMoreBtn = document.getElementById("viewMoreBtn");
const viewMoreLabel = document.getElementById("viewMoreLabel");
const viewMoreCount = document.getElementById("viewMoreCount");
let isExpanded = false;

function applyViewMore(matchedChips) {
    // matchedChips = array of chips that pass search/filter
    const total = matchedChips.length;
    const hidden = total - INITIAL_VISIBLE;

    matchedChips.forEach((chip, i) => {
        if (isExpanded || i < INITIAL_VISIBLE) {
            chip.style.display = "";
        } else {
            chip.style.display = "none";
        }
    });

    if (hidden > 0) {
        viewMoreBtn.style.display = "block";
        if (isExpanded) {
            viewMoreLabel.textContent = "Show Less";
            viewMoreCount.textContent = "";
            viewMoreBtn.querySelector("i").classList.replace("fa-chevron-down", "fa-chevron-up");
        } else {
            viewMoreLabel.textContent = "View More";
            viewMoreCount.textContent = `+${hidden} more`;
            viewMoreBtn.querySelector("i").classList.replace("fa-chevron-up", "fa-chevron-down");
        }
    } else {
        viewMoreBtn.style.display = "none";
    }
}

if (viewMoreBtn) {
    viewMoreBtn.addEventListener("click", () => {
        isExpanded = !isExpanded;
        filterServices();
    });
}

// ── Service search & filter ───────────────────────────────────
if (svcSearch) {
    svcSearch.addEventListener("input", () => {
        isExpanded = false; // reset collapse when searching
        filterServices();
    });
}

document.querySelectorAll(".type-pill").forEach(pill => {
    pill.addEventListener("click", () => {
        document.querySelectorAll(".type-pill").forEach(p => p.classList.remove("active"));
        pill.classList.add("active");
        isExpanded = false; // reset collapse on type filter change
        filterServices();
    });
});

function filterServices() {
    const q = svcSearch ? svcSearch.value.toLowerCase().trim() : "";
    const type = document.querySelector(".type-pill.active")?.dataset.type ?? "all";
    const chips = document.querySelectorAll(".svc-chip");

    const matchedChips = [];
    chips.forEach(chip => {
        const matches = chip.dataset.name.includes(q) && (type === "all" || chip.dataset.type === type);
        if (!matches) {
            chip.style.display = "none"; // hide non-matching chips
        } else {
            matchedChips.push(chip);
        }
    });

    if (noResult) noResult.style.display = matchedChips.length === 0 ? "block" : "none";

    applyViewMore(matchedChips);
}

// Init on page load
filterServices();

// ── Selected service chips ────────────────────────────────────
function updateSelectedChips() {
    const checked = document.querySelectorAll(".svc-checkbox:checked");
    if (selectedChips) selectedChips.innerHTML = "";
    checked.forEach(cb => {
        const chip = document.createElement("span");
        chip.className = "sel-chip";
        chip.innerHTML = `<i class="fa-solid ${cb.dataset.icon} text-[10px]"></i>${cb.dataset.label}<button type="button" onclick="uncheckService('${cb.value}')">×</button>`;
        if (selectedChips) selectedChips.appendChild(chip);
    });
    if (selectedChipsWrap) selectedChipsWrap.classList.toggle("hidden", checked.length === 0);
}

function uncheckService(id) {
    const cb = document.querySelector(`.svc-checkbox[value='${id}']`);
    if (cb) {
        cb.checked = false;
        updateSelectedChips();
    }
}

document.querySelectorAll(".svc-checkbox").forEach(cb => {
    cb.addEventListener("change", updateSelectedChips);
});

// ── Form submit (both Add Member & Skip use this) ─────────────
memberForm.addEventListener("submit", async e => {
    e.preventDefault();

    // Disable both submit buttons
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin text-xs"></i> Saving…`;
    }
    if (skipBtn) {
        skipBtn.disabled = true;
    }

    try {
        const fd = new FormData(memberForm);
        const res = await fetch("../../actions/members/add-member-action.php", {
            method: "POST",
            body: fd
        });
        const r = await res.json();

        if (r.status === "redirect") {
            window.location.href = r.url;
        } else if (r.status === "success") {
            showToast(r.message, "success");
        } else {
            showToast(r.message || "Something went wrong!", "error");
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="fa-solid fa-user-plus text-xs"></i> Add Member`;
            }
            if (skipBtn) skipBtn.disabled = false;
        }
    } catch {
        showToast("Something went wrong!", "error");
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = `<i class="fa-solid fa-user-plus text-xs"></i> Add Member`;
        }
        if (skipBtn) skipBtn.disabled = false;
    }
});