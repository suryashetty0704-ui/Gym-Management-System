/* ══════════════════════════════════════════════════════
           STATE
        ══════════════════════════════════════════════════════ */
let filteredData = [...ALL_MEMBERS];
let currentPage = 1;
let perPage = 20;
let sortAscMap = {};

/* ══════════════════════════════════════════════════════
   UNDO / REDO HISTORY STACKS
   Each entry: { action: 'delete', id, name, memberData }
══════════════════════════════════════════════════════ */
let undoHistory = []; // Stack of past actions
let redoHistory = []; // Stack of undone actions

/* ══════════════════════════════════════════════════════
   DOM REFS
══════════════════════════════════════════════════════ */
const searchInput = document.getElementById('searchInput');
const filterPlan = document.getElementById('filterPlan');
const filterTrainer = document.getElementById('filterTrainer');
const filterStatus = document.getElementById('filterStatus');
const filterExpire = document.getElementById('filterExpire');
const startDate = document.getElementById('startDate');
const endDate = document.getElementById('endDate');
const customDateBox = document.getElementById('customDateBox');
const applyCustomFilter = document.getElementById('applyCustomFilter');
const perPageSelect = document.getElementById('perPageSelect');
const undoBtn = document.getElementById('undoBtn');
const redoBtn = document.getElementById('redoBtn');
const filterPaymentType = document.getElementById('filterPaymentType');



applyCustomFilter.addEventListener('click', () => {
    applyFilters();
});
/* ══════════════════════════════════════════════════════
   HELPERS
══════════════════════════════════════════════════════ */
function truncStr(str, len) {
    if (!str) return '-';
    str = String(str);
    return str.length > len ? str.substring(0, len) + '…' : str;
}

function escHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

/* ══════════════════════════════════════════════════════
   TOAST SYSTEM
══════════════════════════════════════════════════════ */
function showToast(msg, type = 'success') {
    const area = document.getElementById('toastArea');
    const t = document.createElement('div');
    t.className = `toast-item ${type}`;

    const icons = {
        success: '✓',
        error: '✕',
        info: 'ℹ'
    };
    t.innerHTML = `
            <span style="font-size:14px;opacity:.7">${icons[type] || '✓'}</span>
            <span style="flex:1">${escHtml(msg)}</span>`;
    area.appendChild(t);
    setTimeout(() => dismissToast(t), 3200);
}

function dismissToast(el) {
    if (!el || el.dataset.dismissed) return;
    el.dataset.dismissed = '1';
    el.classList.add('dismissing');
    setTimeout(() => el.remove(), 300);
}

/* ══════════════════════════════════════════════════════
   TOOLBAR STATE SYNC
   Updates button disabled states + count badge
══════════════════════════════════════════════════════ */
function syncToolbar() {
    const hasUndo = undoHistory.length > 0;
    const hasRedo = redoHistory.length > 0;

    undoBtn.disabled = !hasUndo;
    redoBtn.disabled = !hasRedo;

    // Update count badge
    const badge = document.getElementById('undoCountBadge');
    const total = undoHistory.length;
    badge.textContent = total;
    if (total > 0) {
        badge.style.background = '#7c3aed';
        badge.style.color = '#fff';
    } else {
        badge.style.background = '#e5e7eb';
        badge.style.color = '#9ca3af';
    }

    // Update undo tooltip to show member name
    if (hasUndo) {
        const last = undoHistory[undoHistory.length - 1];
        undoBtn.setAttribute('data-tip', `Undo: Delete "${last.name}" (Ctrl+Z)`);
    } else {
        undoBtn.setAttribute('data-tip', 'Nothing to undo');
    }

    // Update redo tooltip
    if (hasRedo) {
        const last = redoHistory[redoHistory.length - 1];
        redoBtn.setAttribute('data-tip', `Redo: Delete "${last.name}" (Ctrl+Y)`);
    } else {
        redoBtn.setAttribute('data-tip', 'Nothing to redo');
    }
}

/* ══════════════════════════════════════════════════════
   PUSH DELETE ACTION  (called after successful delete)
══════════════════════════════════════════════════════ */
function pushDeleteAction(id, name, memberData) {
    undoHistory.push({
        action: 'delete',
        id,
        name,
        memberData
    });
    redoHistory = []; // New action clears redo stack (MS Word behaviour)
    syncToolbar();
}

/* ══════════════════════════════════════════════════════
   UNDO  — restores last deleted member
══════════════════════════════════════════════════════ */
async function handleUndo() {
    if (undoHistory.length === 0) return;

    const entry = undoHistory.pop();
    syncToolbar();

    try {
        const fd = new FormData();
        fd.append('id', entry.id);
        const res = await fetch('../../actions/members/restore-member.php', {
            method: 'POST',
            body: fd
        });
        const data = await res.json();

        if (data.status === 'success') {
            // Re-insert the member into ALL_MEMBERS
            ALL_MEMBERS.unshift(entry.memberData);

            // Move to redo stack
            redoHistory.push(entry);
            syncToolbar();

            // Re-render table and highlight the restored row
            applyFilters();
            requestAnimationFrame(() => {
                const rowEl = document.querySelector(`#tableBody tr[data-id="${entry.id}"]`);
                if (rowEl) {
                    rowEl.classList.add('row-restored');
                    setTimeout(() => rowEl.classList.remove('row-restored'), 1200);
                    rowEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                }
            });

            showToast(`↩ Undo: "${entry.name}" restored`, 'success');
        } else {
            // Rollback: push back to undo
            undoHistory.push(entry);
            syncToolbar();
            showToast(data.message || 'Undo failed', 'error');
        }
    } catch {
        undoHistory.push(entry);
        syncToolbar();
        showToast('Server error during undo', 'error');
    }
}

/* ══════════════════════════════════════════════════════
   REDO  — re-deletes the last undone member
══════════════════════════════════════════════════════ */
async function handleRedo() {
    if (redoHistory.length === 0) return;

    const entry = redoHistory.pop();
    syncToolbar();

    // Animate the row before calling server
    const rowEl = document.querySelector(`#tableBody tr[data-id="${entry.id}"]`);
    if (rowEl) rowEl.classList.add('row-redo-deleting');

    try {
        const res = await fetch('../../actions/members/delete-member.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + entry.id
        });
        const text = await res.text();
        const ok = text.trim() === 'success';

        if (ok) {
            // Remove from ALL_MEMBERS
            const idx = ALL_MEMBERS.findIndex(m => String(m.id) === String(entry.id));
            if (idx !== -1) ALL_MEMBERS.splice(idx, 1);

            // Push back to undo stack
            undoHistory.push(entry);
            syncToolbar();

            // Re-render after animation
            setTimeout(() => applyFilters(), 500);

            showToast(`↪ Redo: "${entry.name}" deleted`, 'info');
        } else {
            // Rollback
            if (rowEl) rowEl.classList.remove('row-redo-deleting');
            redoHistory.push(entry);
            syncToolbar();
            showToast('Redo failed', 'error');
        }
    } catch {
        if (rowEl) rowEl.classList.remove('row-redo-deleting');
        redoHistory.push(entry);
        syncToolbar();
        showToast('Server error during redo', 'error');
    }
}

/* ══════════════════════════════════════════════════════
   KEYBOARD SHORTCUTS  Ctrl+Z / Ctrl+Y
══════════════════════════════════════════════════════ */
document.addEventListener('keydown', function (e) {
    // Skip if focus is inside an input/textarea/select
    const tag = document.activeElement?.tagName?.toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

    if (e.ctrlKey && !e.shiftKey && e.key === 'z') {
        e.preventDefault();
        handleUndo();
    }
    if (e.ctrlKey && (e.key === 'y' || (e.shiftKey && e.key === 'z'))) {
        e.preventDefault();
        handleRedo();
    }
});

/* ══════════════════════════════════════════════════════
   DELETE MODAL + EXECUTE DELETE
══════════════════════════════════════════════════════ */
let _deleteId = null;
let _deleteName = null;

function openDeleteModal(id, name) {
    _deleteId = id;
    _deleteName = name;
    document.getElementById('deleteMemberName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    closeDeleteModal();
    await executeDelete(_deleteId, _deleteName);
});

/**
 * Soft-delete a member via AJAX.
 * On success: removes from DOM + ALL_MEMBERS, pushes to undoHistory.
 */
async function executeDelete(id, name) {
    // Snapshot the member data before removal (needed for undo)
    const memberData = ALL_MEMBERS.find(m => String(m.id) === String(id));

    // Optimistic UI: fade row out
    const rowEl = document.querySelector(`#tableBody tr[data-id="${id}"]`);
    if (rowEl) rowEl.classList.add('row-deleting');

    try {
        const res = await fetch('../../actions/members/delete-member.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + id
        });
        const text = await res.text();
        const ok = text.trim() === 'success';

        if (ok) {
            // Remove from ALL_MEMBERS immediately
            const idx = ALL_MEMBERS.findIndex(m => String(m.id) === String(id));
            if (idx !== -1) ALL_MEMBERS.splice(idx, 1);

            // Push to undo stack (this also clears redoHistory)
            if (memberData) pushDeleteAction(id, name, memberData);

            // Re-render after animation
            setTimeout(() => applyFilters(), 380);

            showToast(`"${name}" deleted — press Ctrl+Z to undo`, 'info');
        } else {
            if (rowEl) rowEl.classList.remove('row-deleting');
            showToast('Delete failed', 'error');
        }
    } catch {
        if (rowEl) rowEl.classList.remove('row-deleting');
        showToast('Server error', 'error');
    }
}

/* ══════════════════════════════════════════════════════
   FILTERS
══════════════════════════════════════════════════════ */
function applyFilters() {
    const search = searchInput.value.toLowerCase().trim();
    const plan = filterPlan.value;
    const trainer = filterTrainer.value;
    const status = filterStatus.value;
    const expireFilter = filterExpire.value;
    const paymentType = filterPaymentType.value;


    let today = new Date();
    today.setHours(0, 0, 0, 0);

    filteredData = ALL_MEMBERS.filter(m => {

        const matchSearch = !search ||
            (m.member_name ?? '').toLowerCase().includes(search) ||
            (m.phone ?? '').toLowerCase().includes(search);

        const matchPlan = !plan || m.plan_name === plan;

        const matchTrainer = !trainer ||
            (trainer === 'unassigned'
                ? (!m.trainer_id)
                : String(m.trainer_id) === trainer);

        const matchStatus = !status || m.status === status;
        const matchPaymentType = !paymentType || m.payment_type === paymentType;

        /*  EXPIRE FILTER */
        let matchExpire = true;

        if (expireFilter) {

            if (!m.expire_date) {
                matchExpire = false;
                return false;
            }

            let exp = new Date(m.expire_date);
            exp.setHours(0, 0, 0, 0);

            let diffDays = (exp - today) / (1000 * 60 * 60 * 24);

            switch (expireFilter) {

                case "expired":
                    matchExpire = diffDays < 0;
                    break;

                case "expired_today":
                    matchExpire = diffDays === -1;
                    break;

                case "expired_week":
                    matchExpire = diffDays < 0 && diffDays >= -7;
                    break;

                case "expired_month":
                    matchExpire = diffDays < 0 && diffDays >= -30;
                    break;

                case "expired_6month":
                    matchExpire = diffDays < 0 && diffDays >= -180;
                    break;
                case "soon":
                    matchExpire = diffDays >= 0;
                    break;
                case "soon_today":
                    matchExpire = diffDays === 0;
                    break;

                case "soon_week":
                    matchExpire = diffDays >= 0 && diffDays <= 7;
                    break;

                case "soon_month":
                    matchExpire = diffDays >= 0 && diffDays <= 30;
                    break;

                case "soon_6month":
                    matchExpire = diffDays >= 0 && diffDays <= 180;
                    break;

                default:
                    matchExpire = true;
            }

            if (expireFilter === "custom_expired" || expireFilter === "custom_expiring") {

                if (m.expire_date && startDate.value && endDate.value) {

                    let exp = new Date(m.expire_date);
                    let start = new Date(startDate.value);
                    let end = new Date(endDate.value);
                    let today = new Date();

                    exp.setHours(0, 0, 0, 0);
                    start.setHours(0, 0, 0, 0);
                    end.setHours(0, 0, 0, 0);
                    today.setHours(0, 0, 0, 0);

                    if (expireFilter === "custom_expired") {
                        matchExpire = exp < today && exp >= start && exp <= end;
                    }

                    if (expireFilter === "custom_expiring") {
                        matchExpire = exp >= today && exp >= start && exp <= end;
                    }

                } else {
                    matchExpire = false;
                }
            }
        }

        return matchSearch && matchPlan && matchTrainer && matchStatus && matchExpire && matchPaymentType;
    });
    /* CUSTOM FILTER */



    currentPage = 1;
    renderTable();
}

function resetFilters() {
    searchInput.value = '';
    filterPlan.value = '';
    filterTrainer.value = '';
    filterStatus.value = '';
    filterExpire.value = '';
    filterPaymentType.value = '';
    startDate.value = '';
    endDate.value = '';

    customDateBox.classList.add('hidden');
    applyFilters();
}

searchInput.addEventListener('input', applyFilters);
filterPlan.addEventListener('change', applyFilters);
filterTrainer.addEventListener('change', applyFilters);
filterStatus.addEventListener('change', applyFilters);
filterExpire.addEventListener('change', applyFilters);
filterPaymentType.addEventListener('change', applyFilters);
filterExpire.addEventListener('change', () => {
    if (filterExpire.value === 'custom_expired' || filterExpire.value === 'custom_expiring') {
        customDateBox.classList.remove('hidden');
    } else {
        customDateBox.classList.add('hidden');
    }
    applyFilters();
});
perPageSelect.addEventListener('change', () => {
    perPage = perPageSelect.value === '100' ? Infinity : parseInt(perPageSelect.value);
    currentPage = 1;
    renderTable();
});

/* ══════════════════════════════════════════════════════
   SORT
══════════════════════════════════════════════════════ */
const SORT_KEYS = ['id', 'member_name', 'phone', 'plan_name', 'trainer_name', 'join_date', 'status'];

function sortTable(colIndex) {
    const key = SORT_KEYS[colIndex];
    sortAscMap[colIndex] = !sortAscMap[colIndex];
    filteredData.sort((a, b) => {
        let av = a[key] ?? '',
            bv = b[key] ?? '';
        const an = parseFloat(av),
            bn = parseFloat(bv);
        if (!isNaN(an) && !isNaN(bn)) return sortAscMap[colIndex] ? an - bn : bn - an;
        return sortAscMap[colIndex] ?
            String(av).localeCompare(String(bv)) :
            String(bv).localeCompare(String(av));
    });
    currentPage = 1;
    renderTable();
}

/* ══════════════════════════════════════════════════════
   RENDER ROW
══════════════════════════════════════════════════════ */
function renderRow(m, sno) {
    const mJson = escHtml(JSON.stringify(m));
    const isLow = !m.trainer_id || m.trainer_id === '' || m.trainer_id === null;

    const trainerCell = isLow ?
        `<span class="text-red-500 text-xs font-medium">Not Assigned</span>` :
        `<span class="text-gray-700 text-sm"
                   ${(m.trainer_name?.length > 14) ? `data-tip="${escHtml(m.trainer_name)}"` : ''}>
                   ${truncStr(m.trainer_name, 14)}
               </span>`;

    const statusBadge = m.status === 'active' ?
        '<span class="text-green-700 px-2 py-0.5 rounded text-xs">Active</span>' :
        '<span class="text-red-500 px-2 py-0.5 rounded text-xs">Blocked</span>';
    const isExpired = m.expire_date
        ? new Date(m.expire_date).setHours(0, 0, 0, 0) < new Date().setHours(0, 0, 0, 0)
        : false;
    return `
<tr class="border-t hover:bg-gray-50 transition-colors ${isExpired ? 'bg-red-50' : ''}" data-id="${m.id}">
    <td class="px-3 py-2 text-center">
        <input type="checkbox" class="row-chk accent-purple-600 cursor-pointer"
               value="${m.id}" onchange="updateBulkBtn()">
    </td>
    <td class="px-3 py-2">${sno}</td>
    <td class="px-3 py-2">${escHtml(m.id)}</td>
    <td class="px-2 py-2"
        ${(m.member_name?.length > 18) ? `data-tip="${escHtml(m.member_name)}"` : ''}>
        ${truncStr(m.member_name, 18)}
    </td>
    <td class="px-2">${escHtml(m.phone)}</td>
    <td class="px-2"><span>${truncStr(m.plan_name, 14) || '—'}</span></td>
    <td class="px-2">
        <span ${(m.service_names?.length > 20) ? `data-tip="${escHtml(m.service_names)}"` : ''}>
            ${truncStr(m.service_names, 20) || '—'}
        </span>
    </td>
    <td class="px-2">${trainerCell}</td>
   <td class="px-2">${escHtml(m.join_date)}</td>
<td class="px-2">
    ${m.expire_date
            ? (isExpired
                ? `<span class="text-red-500 font-medium">${m.expire_date} (Expired)</span>`
                : m.expire_date)
            : 'N/A'}
</td>
    <td class="px-2">${statusBadge}</td>
  <td class="px-2 space-x-2 whitespace-nowrap py-2">

    

    <!-- WHATSAPP -->
    <button onclick="sendWhatsApp('${m.phone}', '${m.member_name}', '${m.expire_date}', '${m.id}', '${m.payment_type}')"
        class="text-green-600 hover:text-green-800 text-sm">
        <i class="fa-brands fa-whatsapp"></i>
    </button>

    <!-- CALL -->
    <a href="tel:${m.phone ? m.phone.replace(/\D/g, '') : ''}"
       class="text-purple-600 hover:text-purple-800 text-sm">
        <i class="fa-solid fa-phone"></i>
    </a>

   
        <!-- EDIT -->
    <button onclick='openEditModal(${mJson})'
        class="text-blue-600 hover:text-blue-800 text-sm">
        <i class="fa-solid fa-pen-to-square"></i>
    </button>

    <!-- DELETE -->
    <button onclick="openDeleteModal(${escHtml(m.id)}, '${escHtml(m.member_name)}')"
        class="text-red-500 hover:text-red-700 text-sm">
        <i class="fa-solid fa-trash"></i>
    </button>

${m.payment_type === 'emi' && hasPendingEmi(m.id) ? `
   <button onclick="payEmi(${m.id})"
    class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
    Pay
</button>
` : ''}
     <!--  RENEW BUTTON (ONLY EXPIRED) -->
    ${isExpired ? `
        <button onclick="renewMember(${m.id})"
            class="text-orange-600 hover:text-orange-800 text-sm font-semibold">
            Renew
        </button>
    ` : ''}

</td>

    
    
</tr>`;
}







function payEmi(memberId) {

    const rows = ALL_INSTALLMENTS.filter(i => i.member_id == memberId);

    if (rows.length === 0) {
        alert("No EMI found");
        return;
    }

    const paymentId = rows[0].payment_id;

    //  member_id bhi bhejo
    window.location.href = `../payments/add-payment.php?payment_id=${paymentId}&member_id=${memberId}`;
}
// whatsapp function 

function sendWhatsApp(phone, name, expireDate, memberId, paymentType) {

    if (!phone) {
        alert("Phone number not available");
        return;
    }

    let message = "";

    // EMI logic
    if (paymentType && paymentType.toLowerCase() === "emi") {

        const nextEmi = getNextEmi(memberId);

        if (nextEmi) {

            const date = nextEmi.due_date
                ? new Date(nextEmi.due_date).toLocaleDateString('en-GB')
                : 'N/A';

            message = `Hello ${name},

Your next EMI of ₹${nextEmi.amount} is due on ${date}.

Please pay on time to continue your membership.

Thank you,
${GYM_NAME}`;

        } else {
            message = `Hello ${name}, all your EMI payments are completed. Thank you!`;
        }
    }

    // Expiry logic
    else {

        if (expireDate) {
            const formattedDate = new Date(expireDate).toLocaleDateString('en-GB');

            message = `Hello ${name}, your membership will expire on ${formattedDate}.`;
        }

        // fallback (IMPORTANT)
        if (!message) {
            message = `Hello ${name}, thank you for being with us `;
        }
    }

    // Phone format
    phone = phone.replace(/\D/g, '');
    if (phone.length === 10) phone = "91" + phone;

    const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
    window.open(url, '_blank');
}

// EMI whatsapp msg work 
function getNextEmi(memberId) {

    const rows = ALL_INSTALLMENTS
        .filter(i => i.member_id == memberId && i.status !== 'paid')
        .sort((a, b) => new Date(a.due_date) - new Date(b.due_date));

    return rows.length > 0 ? rows[0] : null;
}


/* ══════════════════════════════════════════════════════
   RENDER TABLE
══════════════════════════════════════════════════════ */
function renderTable() {
    const tbody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    // const rowCountEl = document.getElementById('rowCount');
    const total = filteredData.length;
    const pageSize = perPage === Infinity ? total : perPage;
    const totalPages = Math.ceil(total / pageSize) || 1;

    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * pageSize;
    const end = Math.min(start + pageSize, total);
    const pageData = filteredData.slice(start, end);

    // rowCountEl.textContent = total + ' member' + (total !== 1 ? 's' : '');

    if (total === 0) {
        tbody.innerHTML = '';
        noResults.classList.remove('hidden');
        updateFooter(0, 0, 0, 0, 0);
        return;
    }
    noResults.classList.add('hidden');
    tbody.innerHTML = pageData.map((m, idx) => renderRow(m, start + idx + 1)).join('');
    updateFooter(start, end, total, totalPages, pageSize);

    document.getElementById('selectAllChk').checked = false;
    updateBulkBtn();
}

/* ══════════════════════════════════════════════════════
   FOOTER / PAGINATION
══════════════════════════════════════════════════════ */
function updateFooter(start, end, total, totalPages, pageSize) {
    const info = document.getElementById('paginationInfo');
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const viewAllBtn = document.getElementById('viewAllBtn');
    const loadMoreCount = document.getElementById('loadMoreCount');
    const pageNumbers = document.getElementById('pageNumbers');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    if (total === 0) {
        info.textContent = '';
        loadMoreBtn.classList.add('hidden');
        viewAllBtn.classList.add('hidden');
        pageNumbers.innerHTML = '';
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        return;
    }

    info.textContent = `Showing ${start + 1}–${end} of ${total}`;

    const remaining = total - end;
    if (remaining > 0 && perPage !== Infinity) {
        loadMoreCount.textContent = Math.min(perPage, remaining);
        loadMoreBtn.classList.remove('hidden');
        viewAllBtn.classList.remove('hidden');
    } else {
        loadMoreBtn.classList.add('hidden');
        viewAllBtn.classList.add('hidden');
    }

    pageNumbers.innerHTML = '';
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - 2);
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);
    if (endPage - startPage < maxVisible - 1) startPage = Math.max(1, endPage - maxVisible + 1);

    if (startPage > 1) {
        pageNumbers.innerHTML += pageBtn(1, currentPage);
        if (startPage > 2) pageNumbers.innerHTML += `<span class="text-xs text-gray-400 px-1">…</span>`;
    }
    for (let i = startPage; i <= endPage; i++) pageNumbers.innerHTML += pageBtn(i, currentPage);
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) pageNumbers.innerHTML += `<span class="text-xs text-gray-400 px-1">…</span>`;
        pageNumbers.innerHTML += pageBtn(totalPages, currentPage);
    }

    prevBtn.disabled = currentPage <= 1;
    nextBtn.disabled = currentPage >= totalPages;
}

function pageBtn(page, active) {
    return `<button onclick="goToPage(${page})"
    class="page-btn text-xs border px-2.5 py-1.5 rounded ${page === active ? 'active' : 'text-gray-600 hover:bg-gray-100'}">
    ${page}</button>`;
}

function goToPage(page) {
    const pageSize = perPage === Infinity ? filteredData.length : perPage;
    const totalPages = Math.ceil(filteredData.length / pageSize) || 1;
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderTable();
    document.getElementById('tableWrapper').scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function loadMore() {
    const pageSize = perPage === Infinity ? filteredData.length : perPage;
    const curEnd = currentPage * pageSize;
    const newEnd = Math.min(curEnd + pageSize, filteredData.length);
    const extra = filteredData.slice(curEnd, newEnd);
    const tbody = document.getElementById('tableBody');
    const loaded = tbody.querySelectorAll('tr').length;
    extra.forEach((m, idx) => tbody.insertAdjacentHTML('beforeend', renderRow(m, loaded + idx + 1)));
    currentPage++;
    const totalShown = Math.min(currentPage * pageSize, filteredData.length);
    document.getElementById('paginationInfo').textContent = `Showing 1–${totalShown} of ${filteredData.length}`;
    const rem = filteredData.length - totalShown;
    if (rem <= 0) {
        document.getElementById('loadMoreBtn').classList.add('hidden');
        document.getElementById('viewAllBtn').classList.add('hidden');
    } else {
        document.getElementById('loadMoreCount').textContent = Math.min(pageSize, rem);
    }
}

function viewAll() {
    perPageSelect.value = '100';
    perPage = Infinity;
    currentPage = 1;
    renderTable();
}

/* ══════════════════════════════════════════════════════
   BULK SELECT
══════════════════════════════════════════════════════ */
function toggleSelectAll(checked) {
    document.querySelectorAll('#tableBody .row-chk').forEach(c => c.checked = checked);
    updateBulkBtn();
}

function updateBulkBtn() {
    const count = document.querySelectorAll('#tableBody .row-chk:checked').length;
    document.getElementById('bulkCount').textContent = count;
    document.getElementById('selectedCount').textContent = count;
    const btn = document.getElementById('bulkAssignBtn');
    btn.classList.toggle('hidden', count === 0);
    btn.classList.toggle('flex', count > 0);
}

/* ══════════════════════════════════════════════════════
   EDIT MODAL
══════════════════════════════════════════════════════ */
function openEditModal(m) {
    document.getElementById('edit_id').value = m.id;
    document.getElementById('edit_name').value = m.member_name ?? '';
    document.getElementById('edit_phone').value = m.phone ?? '';
    document.getElementById('edit_plan').value = m.plan_id ?? '';
    document.getElementById('edit_trainer').value = m.trainer_id ?? '';
    document.getElementById('edit_join').value = m.join_date ?? '';
    document.getElementById(m.status === 'active' ? 'editStatusActive' : 'editStatusBlocked').checked = true;
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
}

document.getElementById('editForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const fd = new FormData(this);
    try {
        const res = await fetch('../../actions/members/update-member.php', {
            method: 'POST',
            body: fd
        });
        const text = await res.text();
        let r;
        try {
            r = JSON.parse(text);
        } catch {
            r = null;
        }
        if (r && r.status === 'success') {
            showToast('Member updated successfully!', 'success');
            closeEditModal();
            setTimeout(() => location.reload(), 900);
        } else {
            showToast(r?.message || 'Update failed', 'error');
        }
    } catch {
        showToast('Server error', 'error');
    }
});

/* ══════════════════════════════════════════════════════
   BULK ASSIGN MODAL
══════════════════════════════════════════════════════ */
function openAssignModal() {
    document.getElementById('bulkTrainerSelect').value = '';
    document.getElementById('assignModal').classList.remove('hidden');
    document.getElementById('assignModal').classList.add('flex');
}

function closeAssignModal() {
    document.getElementById('assignModal').classList.add('hidden');
    document.getElementById('assignModal').classList.remove('flex');
}

async function submitBulkAssign() {
    const trainerId = document.getElementById('bulkTrainerSelect').value;
    const selectedIds = [...document.querySelectorAll('#tableBody .row-chk:checked')].map(c => c.value);
    if (!trainerId) {
        showToast('Please select a trainer', 'error');
        return;
    }
    if (!selectedIds.length) {
        showToast('No members selected', 'error');
        return;
    }

    try {
        const fd = new FormData();
        fd.append('trainer_id', trainerId);
        selectedIds.forEach(id => fd.append('member_ids[]', id));
        const res = await fetch('../../actions/members/assign-trainer.php', {
            method: 'POST',
            body: fd
        });
        const text = await res.text();
        let r;
        try {
            r = JSON.parse(text);
        } catch {
            r = null;
        }
        if (r && r.status === 'success') {
            showToast(`Trainer assigned to ${selectedIds.length} member(s)`, 'success');
            closeAssignModal();
            setTimeout(() => location.reload(), 900);
        } else {
            showToast(r?.message || 'Assign failed', 'error');
        }
    } catch {
        showToast('Server error', 'error');
    }
}

/* ══════════════════════════════════════════════════════
   BOOT
══════════════════════════════════════════════════════ */
syncToolbar(); // Initialize toolbar (both buttons disabled)
renderTable();




function renewMember(memberId) {
    window.location.href = `../payments/add-payment.php?renew_member_id=${memberId}`;
}



function hasPendingEmi(memberId) {
    const rows = ALL_INSTALLMENTS.filter(i => i.member_id == memberId);

    if (rows.length === 0) return false;

    // check any unpaid installment
    return rows.some(i => i.status !== 'paid');
}   