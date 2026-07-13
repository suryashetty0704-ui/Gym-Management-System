/* ── Elements ── */
const memberSelect = document.getElementById("memberSelect");
const planSelect = document.getElementById("planSelect");
const amountInput = document.getElementById("amount");
const discountInput = document.getElementById("discount");
const finalPriceInput = document.getElementById("finalPrice");
const totalDisplay = document.getElementById("totalDisplay");
const priceBreakdown = document.getElementById("priceBreakdown");
const paymentDate = document.getElementById("paymentDate");
const paymentTime = document.getElementById("paymentTime");
const dueDate = document.getElementById("dueDate");
const svcSearch = document.getElementById("svcSearch");
const noResult = document.getElementById("noResult");
const toastArea = document.getElementById("toastArea");
const submitBtn = document.getElementById("submitBtn");
const successModal = document.getElementById("successModal");
const debugBox = document.getElementById("debugBox");
const viewMoreBtn = document.getElementById("viewMoreBtn");
const viewMoreLabel = document.getElementById("viewMoreLabel");
const viewMoreCount = document.getElementById("viewMoreCount");

const paymentType = document.getElementById("paymentType");
const emiSection = document.getElementById("emiSection");
const installmentsInput = document.getElementById("installments");
const firstPaymentInput = document.getElementById("firstPayment");
const emiAmountInput = document.getElementById("emiAmount");


if (paymentType) {
    paymentType.onchange = () => {
        if (paymentType.value === "emi") {
            emiSection.classList.remove("hidden");
        } else {
            emiSection.classList.add("hidden");
        }
        updatePaymentSummary();
    };
}


function calculateEMI() {
    const total = parseFloat(finalPriceInput.value) || 0;
    const installments = parseInt(installmentsInput.value) || 0;
    const first = parseFloat(firstPaymentInput.value) || 0;

    if (paymentType.value !== "emi") return;

    if (installments < 2) {
        emiAmountInput.value = "";
        return;
    }

    const remaining = total - first;

    if (remaining < 0) {
        emiAmountInput.value = "0";
        return;
    }

    const emi = remaining / (installments - 1);
    emiAmountInput.value = emi.toFixed(2);
}

installmentsInput?.addEventListener("input", calculateEMI);
firstPaymentInput?.addEventListener("input", calculateEMI);
firstPaymentInput?.addEventListener("input", updatePaymentSummary);


function generateInstallments() {
    const list = document.getElementById("installmentList");
    if (!list) return;
    if (typeof EXISTING_EMI !== "undefined" && EXISTING_EMI.length > 0) {
        emiSection.classList.remove("hidden");

        let html = "";

        EXISTING_EMI.forEach((emi, index) => {

            const isPaid = emi.status === "paid";

            html += `
            <div style="display:flex;gap:10px;align-items:center;padding:6px 10px;border-bottom:1px solid #eee;">

                <span style="width:120px;">
                    Installment ${index + 1}
                </span>

                <input type="date"
                 value="${emi.due_date ? emi.due_date : ''}"
                    class="f-input"
                    style="max-width:150px;"
                    ${isPaid ? "disabled" : ""}>

                <input type="number"
                    value="${emi.amount}"
                    class="f-input"
                    style="max-width:120px;"
                    ${isPaid ? "disabled" : ""}>

                ${isPaid
                    ? `<span style="color:green;font-size:12px;">Paid</span>`
                    : `<button onclick="selectAndSubmitEmi(${emi.id})"
                        style="background:#4f46e5;color:white;padding:4px 10px;border-radius:6px;font-size:12px;">
                        Pay
                       </button>`
                }

            </div>`;
        });

        list.innerHTML = html;

        updatePaymentSummary(); //  ADD THIS LINE

        return;
    }
    const total = parseFloat(finalPriceInput.value) || 0;
    const installments = parseInt(installmentsInput.value) || 0;
    const first = parseFloat(firstPaymentInput.value) || 0;

    if (paymentType.value !== "emi" || installments < 1) {
        list.innerHTML = "";
        return;
    }

    const startDate = new Date(paymentDate.value);
    let html = "";

    let remaining = total - first;
    let emi = installments > 1 ? remaining / (installments - 1) : 0;
    const today = new Date().toISOString().split('T')[0];
    for (let i = 1; i <= installments; i++) {
        let date = new Date(startDate);
        date.setMonth(date.getMonth() + (i - 1));

        let amount = (i === 1) ? first : emi;
        html += `
<div style="display:flex;gap:10px;align-items:center;padding:6px 10px;border-bottom:1px solid #eee;">
    
    <span style="width:120px;">Installment ${i}</span>

    <input type="date" 
       name="installment_dates[]" 
       value="${i === 1 ? paymentDate.value : ''}" 
       class="f-input emi-date" 
       style="max-width:150px;"
       min="${today}"
       required>

    <input type="number" 
           name="installment_amounts[]" 
           value="${amount.toFixed(2)}" 
           class="f-input emi-input" 
           style="max-width:120px;">

</div>`;
    }

    list.innerHTML = html;
    list.innerHTML = html;

    //  LOCK FIRST INSTALLMENT
    const inputs = document.querySelectorAll(".emi-input");
    if (inputs[0]) inputs[0].readOnly = true;

    if (inputs[inputs.length - 1]) {
        inputs[inputs.length - 1].readOnly = true;
    }
}

document.getElementById("paymentForm").addEventListener("submit", function (e) {

    if (paymentType.value === "emi") {

        const dates = document.querySelectorAll("input[name='installment_dates[]']");
        const today = new Date().toISOString().split('T')[0];
        let valid = true;

        dates.forEach((input, index) => {


            if (!input.value || input.value < today) {
                input.style.border = "1px solid red";
                valid = false;
            } else {
                input.style.border = "";
            }
        });

        if (!valid) {
            e.preventDefault();
            showToast("Please select all installment dates", "error");
            return;
        }
    }
});
installmentsInput?.addEventListener("input", generateInstallments);
firstPaymentInput?.addEventListener("input", generateInstallments);
paymentDate?.addEventListener("change", generateInstallments);

function updatePaymentSummary() {

    const total = parseFloat(finalPriceInput.value) || 0;
    let fixedTotal = total;

    if (fixedTotal === 0 && typeof EXISTING_EMI !== "undefined" && EXISTING_EMI.length > 0) {
        fixedTotal = 0;

        EXISTING_EMI.forEach(emi => {
            fixedTotal += parseFloat(emi.amount) || 0;
        });
    }
    const paymentType = document.getElementById("paymentType").value;

    let paid = 0;
    if (typeof EXISTING_EMI !== "undefined" && EXISTING_EMI.length > 0) {

        paid = 0; //  use existing variable (no let)

        EXISTING_EMI.forEach(emi => {
            if (emi.status === "paid") {
                paid += parseFloat(emi.amount) || 0;
            }
        });

        const total = fixedTotal; //  USE FIXED TOTAL
        const pending = Math.max(0, total - paid);

        document.getElementById("paidAmount").textContent =
            paid.toLocaleString('en-IN');

        document.getElementById("pendingAmount").textContent =
            pending.toLocaleString('en-IN');

        return; //  STOP OLD LOGIC
    }
    if (paymentType === "emi") {
        paid = parseFloat(firstPaymentInput.value) || 0;
    } else {
        paid = total;
    }

    const pending = Math.max(0, total - paid);

    document.getElementById("paidAmount").textContent =
        paid.toLocaleString('en-IN');

    document.getElementById("pendingAmount").textContent =
        pending.toLocaleString('en-IN');
}


document.addEventListener("input", function (e) {

    if (!e.target.classList.contains("emi-input")) return;

    const inputs = document.querySelectorAll(".emi-input");
    const total = parseFloat(finalPriceInput.value) || 0;

    let sumExceptLast = 0;

    inputs.forEach((inp, index) => {
        if (index !== inputs.length - 1) {
            sumExceptLast += parseFloat(inp.value) || 0;
        }
    });

    // Last installment auto adjust
    let lastIndex = inputs.length - 1;
    let lastAmount = total - sumExceptLast;

    if (lastAmount < 0) lastAmount = 0;

    inputs[lastIndex].value = lastAmount.toFixed(2);

});










/* ── Toast ── */
function showToast(msg, type = "info") {
    const t = document.createElement("div");
    t.className = `toast-item ${type}`;
    t.textContent = msg;
    toastArea.appendChild(t);
    setTimeout(() => t.remove(), 2500);
}

/* ── Default date + time ── */
const now = new Date();
paymentDate.value = now.toISOString().split('T')[0];
paymentTime.value = now.toTimeString().slice(0, 5);

/* ── Price calculation ── */
function calcTotal() {
    const planAmt = parseFloat(amountInput.value) || 0;
    const disc = parseFloat(discountInput.value) || 0;
    let svcTotal = 0;
    document.querySelectorAll(".svc-checkbox:checked").forEach(cb => {
        svcTotal += parseFloat(cb.dataset.price) || 0;
    });
    const total = Math.max(0, planAmt + svcTotal - disc);
    finalPriceInput.value = total;
    totalDisplay.textContent = total.toLocaleString('en-IN');
    priceBreakdown.innerHTML =
        `Plan: ₹${planAmt.toLocaleString('en-IN')} 
     + Services: ₹${svcTotal.toLocaleString('en-IN')} 
     − Discount: ₹${disc.toLocaleString('en-IN')}`;
    calculateEMI();
    generateInstallments();
    updatePaymentSummary();
}

/* ── Due date ── 
   Logic:
   - Start date  = payment_date  (e.g. 1 Jan 2026)
   - Last day    = start + duration_days - 1  (e.g. 1 Jan + 60 - 1 = 1 Mar - 1 = 28 Feb)
   - Next due    = last day + 1  (e.g. 1 Mar 2026)
── */
function updateDueDate() {
    const sel = planSelect.selectedOptions[0];
    if (!sel || !sel.dataset.duration || !paymentDate.value) {
        dueDate.value = "";
        return;
    }

    const durationDays = parseInt(sel.dataset.duration);
    if (!durationDays || durationDays <= 0) {
        dueDate.value = "";
        return;
    }

    // Use UTC to avoid timezone shift bugs
    const [y, m, d] = paymentDate.value.split('-').map(Number);
    const start = new Date(Date.UTC(y, m - 1, d));

    // Last day of plan = start + durationDays - 1
    const lastDay = new Date(start);
    lastDay.setUTCDate(start.getUTCDate() + durationDays - 1);

    // Next due = lastDay + 1
    const nextDue = new Date(lastDay);
    nextDue.setUTCDate(lastDay.getUTCDate() + 1);

    dueDate.value = nextDue.toISOString().split('T')[0];
}

/* ── Count badge ── */
function updateSelectedCount() {
    const checked = document.querySelectorAll(".svc-checkbox:checked");
    const badge = document.getElementById("svcCountBadge");
    const countTxt = document.getElementById("svcCountText");
    const amtTxt = document.getElementById("svcAmtText");
    if (checked.length === 0) {
        badge.classList.add("hidden");
    } else {
        let total = 0;
        checked.forEach(cb => total += parseFloat(cb.dataset.price) || 0);
        countTxt.textContent = `${checked.length} service${checked.length > 1 ? 's' : ''} selected`;
        amtTxt.textContent = `· ₹${total.toLocaleString('en-IN')}`;
        badge.classList.remove("hidden");
    }
}

/* ── Pre-select existing services ── */
function preselectMemberServices(memberId) {
    const enrolled = MEMBER_SERVICES[memberId] || [];
    document.querySelectorAll(".svc-checkbox").forEach(cb => {
        cb.checked = enrolled.includes(parseInt(cb.value));
    });
    updateSelectedCount();
    calcTotal();
}

/* ── View More / Less ── */
const INITIAL_VISIBLE = 6;
let isExpanded = false;

function applyViewMore(matchedChips) {
    const hidden = matchedChips.length - INITIAL_VISIBLE;
    matchedChips.forEach((chip, i) => {
        chip.style.display = (isExpanded || i < INITIAL_VISIBLE) ? "" : "none";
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

/* ── Filter services ── */
if (svcSearch) svcSearch.addEventListener("input", () => {
    isExpanded = false;
    filterServices();
});

document.querySelectorAll(".type-pill").forEach(pill => {
    pill.addEventListener("click", () => {
        document.querySelectorAll(".type-pill").forEach(p => p.classList.remove("active"));
        pill.classList.add("active");
        isExpanded = false;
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
        if (!matches) chip.style.display = "none";
        else matchedChips.push(chip);
    });
    if (noResult) noResult.style.display = matchedChips.length === 0 ? "block" : "none";
    applyViewMore(matchedChips);
}

/* ── Member select ── */
if (memberSelect) {
    memberSelect.onchange = () => {
        const s = memberSelect.selectedOptions[0];
        if (s && s.dataset.planId) {
            planSelect.value = s.dataset.planId;
            planSelect.dispatchEvent(new Event("change"));
        }
    };
}

/* ── Plan select ── */
planSelect.onchange = () => {
    const s = planSelect.selectedOptions[0];
    amountInput.value = s.dataset.price || 0;
    updateDueDate();
    calcTotal();
};

discountInput.oninput = calcTotal;
paymentDate.onchange = updateDueDate;

document.querySelectorAll(".svc-checkbox").forEach(cb => {
    cb.addEventListener("change", () => {
        updateSelectedCount();
        calcTotal();
    });
});

/* ── Init ── */
window.onload = () => {
    if (typeof TEMP_MEMBER !== "undefined" && TEMP_MEMBER) {

        // Plan auto select
        if (TEMP_MEMBER.plan_id) {
            planSelect.value = TEMP_MEMBER.plan_id;
        }

        // Join date use as payment date
        if (TEMP_MEMBER.join_date) {
            paymentDate.value = TEMP_MEMBER.join_date;
        }

        // Trigger calculation
        planSelect.dispatchEvent(new Event("change"));
    }
    calcTotal();
    updateSelectedCount();
    filterServices();
};

/* ── Submit ── */
paymentForm.onsubmit = async (e) => {
    e.preventDefault();
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin text-xs"></i> Saving…`;
    let rawText = "";
    try {
        const res = await fetch("../../actions/payments/add-payment-action.php", {
            method: "POST",
            body: new FormData(paymentForm)
        });
        rawText = await res.text();
        if (rawText.trim().charAt(0) !== '{') {
            debugBox.style.display = "block";
            debugBox.textContent = "⚠️ Server PHP error:\n\n" + rawText;
            showToast("Server error — check below the page", "error");
            submitBtn.disabled = false;
            submitBtn.innerHTML = `<i class="fa-solid fa-floppy-disk text-xs"></i> Save Payment`;
            return;
        }
        const r = JSON.parse(rawText);
        if (r.status === "success") {
            debugBox.style.display = "none";
            showToast(r.message ?? "Payment saved!", "success");
            successModal.classList.remove("hidden");
            successModal.classList.add("flex");
            document.getElementById("pdfFrame").src = r.pdf;
            document.getElementById("downloadBtn").href = r.pdf;
            document.getElementById("memberNameText").innerText =
                TEMP_MEMBER?.member_name || "New Member";
            document.getElementById("memberIdText").innerText = r.member_id ?? r.id ?? "—";
        } else {
            showToast(r.message ?? "Something went wrong", "error");
            submitBtn.disabled = false;
            submitBtn.innerHTML = `<i class="fa-solid fa-floppy-disk text-xs"></i> Save Payment`;
        }
    } catch (err) {
        debugBox.style.display = "block";
        debugBox.textContent = " JS Error: " + err.message + "\n\nRaw:\n" + rawText;
        showToast("Unexpected error", "error");
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<i class="fa-solid fa-floppy-disk text-xs"></i> Save Payment`;
    }
};

function goAddMember() {
    window.location.href = "../members/add-member.php";
}

document.addEventListener("input", function (e) {
    if (e.target.classList.contains("emi-input")) {
        updatePaymentSummary();
    }
});




window.addEventListener("DOMContentLoaded", () => {

    if (typeof FROM_EMI !== "undefined" && FROM_EMI) {

        const paymentType = document.getElementById("paymentType");

        paymentType.value = "emi"; //  force EMI

        paymentType.dispatchEvent(new Event("change")); //  show section

        // ALSO FORCE GENERATION
        setTimeout(() => {
            generateInstallments();
        }, 100);
    }

});



function selectAndSubmitEmi(id) {

    // remove old emi_ids
    document.querySelectorAll("input[name='emi_ids']").forEach(e => e.remove());

    // add new hidden input
    let input = document.createElement("input");
    input.type = "hidden";
    input.name = "emi_ids";
    input.value = id;

    document.getElementById("paymentForm").appendChild(input);

    //  IMPORTANT: trigger same submit event (AJAX)
    document.getElementById("paymentForm").dispatchEvent(
        new Event("submit", { cancelable: true, bubbles: true })
    );
}

