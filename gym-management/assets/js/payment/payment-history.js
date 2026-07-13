/* ── STATE ── */
let filteredData = [...ALL_PRODUCTS];
let currentPage = 1;
let perPage = 20;
let sortAsc = {};

const SORT_KEYS = ['member_id', 'member_name', 'plan_name', 'amount', 'discount', 'final_price', 'payment_date'];

/* ── ELEMENTS ── */
const searchInput = document.getElementById('searchInput');
const filterPlan = document.getElementById('filterPlan');
const perPageSelect = document.getElementById('perPageSelect');
const filterStatus = document.getElementById('filterStatus');
const filterMethod = document.getElementById('filterMethod');

/* ──────────────────────────────
   HELPERS
────────────────────────────── */
function escHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function truncStr(str, len) {
    if (!str) return '-';
    str = String(str);
    return str.length > len ? str.substring(0, len) + '…' : str;
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    if (isNaN(d)) return dateStr;
    return d.toLocaleDateString('en-IN', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

function formatTime(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    if (isNaN(d)) return dateStr;
    return d.toLocaleTimeString('en-IN', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
}

/* ──────────────────────────────
   FILTERS
────────────────────────────── */
function applyFilters() {
    const search = searchInput.value.toLowerCase().trim();
    const plan = filterPlan.value;
    const status = filterStatus.value;
    const method = filterMethod.value;

    filteredData = ALL_PRODUCTS.filter(p => {

        const matchSearch = !search ||
            String(p.member_name ?? '').toLowerCase().includes(search) ||
            String(p.plan_name ?? '').toLowerCase().includes(search) ||
            String(p.member_id ?? '').toLowerCase().includes(search);

        const matchPlan = !plan || p.plan_name === plan;

        const matchStatus = !status || p.payment_status === status;

        const matchMethod = !method || p.payment_method.toLowerCase() === method;

        return matchSearch && matchPlan && matchStatus && matchMethod;
    });

    currentPage = 1;
    renderTable();
}

function resetFilters() {
    searchInput.value = '';
    filterPlan.value = '';
    filterStatus.value = '';
    filterMethod.value = '';
    applyFilters();
}

searchInput.addEventListener('input', applyFilters);
filterPlan.addEventListener('change', applyFilters);
filterStatus.addEventListener('change', applyFilters);
filterMethod.addEventListener('change', applyFilters);
perPageSelect.addEventListener('change', () => {
    perPage = perPageSelect.value === '100' ? Infinity : parseInt(perPageSelect.value);
    currentPage = 1;
    renderTable();
});

/* ──────────────────────────────
   SORT
────────────────────────────── */
function sortTable(colIndex) {
    const key = SORT_KEYS[colIndex];
    sortAsc[colIndex] = !sortAsc[colIndex];
    filteredData.sort((a, b) => {
        let av = a[key] ?? '',
            bv = b[key] ?? '';
        const an = parseFloat(av),
            bn = parseFloat(bv);
        if (!isNaN(an) && !isNaN(bn)) return sortAsc[colIndex] ? an - bn : bn - an;
        return sortAsc[colIndex] ?
            String(av).localeCompare(String(bv)) :
            String(bv).localeCompare(String(av));
    });
    currentPage = 1;
    renderTable();
}

/* ──────────────────────────────
   BUILD ROW
────────────────────────────── */
function buildRow(p, sno) {
    const receiptCell = p.receipt_file ?
        `<a href="${BASE_URL}receipts/${escHtml(p.receipt_file)}" download
                class="inline-flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded">
                <i class="fa-solid fa-download text-xs"></i> Download
           </a>` :
        `<span class="text-gray-400 text-xs">No File</span>`;

    return `
<tr class="border-t hover:bg-gray-50">
    <td class="px-3 py-2">${sno}</td>
    <td class="px-3 py-2">${escHtml(p.member_id)}</td>

    <td class="px-2 py-2">
        ${truncStr(p.member_name, 18)}
    </td>

    <td class="px-2">
        ${truncStr(p.plan_name, 16)}
    </td>

    <td class="px-2">₹${parseFloat(p.amount || 0).toFixed(2)}</td>
    <td class="px-2">₹${parseFloat(p.discount || 0).toFixed(2)}</td>
    <td class="px-2">₹${parseFloat(p.final_price || 0).toFixed(2)}</td>

    <!--  METHOD -->
    <td class="px-2 text-xs font-medium text-gray-600">
        ${(p.payment_method || '-').toUpperCase()}
    </td>

    <!--  STATUS -->
    <td class="px-2">
        ${(p.payment_status || '').toLowerCase() === 'paid'
            ? '<span class=" text-green-700 px-2 py-0.5 ">Paid</span>'
            : '<span class=" text-red-600 px-2 py-0.5 ">Pending</span>'}
    </td>

    <!--  DATE -->
    <td class="px-2">${formatDate(p.payment_date)}</td>

    <!--  TIME -->
    <td class="px-2 text-gray-500">${formatTime(p.created_at)}</td>

    <!--  RECEIPT -->
    <td class="px-2 py-2">${receiptCell}</td>
</tr>
`;
}

/* ──────────────────────────────
   RENDER TABLE
────────────────────────────── */
function renderTable() {
    const tbody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    const rowCountEl = document.getElementById('rowCount');
    const total = filteredData.length;
    const pageSize = perPage === Infinity ? total : perPage;
    const totalPages = Math.ceil(total / pageSize) || 1;

    if (currentPage > totalPages) currentPage = totalPages;
    const start = (currentPage - 1) * pageSize;
    const end = Math.min(start + pageSize, total);
    const pageData = filteredData.slice(start, end);

    rowCountEl.textContent = total + ' payment' + (total !== 1 ? 's' : '');

    if (total === 0) {
        tbody.innerHTML = '';
        noResults.classList.remove('hidden');
        updateFooter(0, 0, 0, 0, 0);
        return;
    }
    noResults.classList.add('hidden');

    let html = '';
    pageData.forEach((p, idx) => {
        html += buildRow(p, start + idx + 1);
    });
    tbody.innerHTML = html;
    updateFooter(start, end, total, totalPages, pageSize);
}

/* ──────────────────────────────
   FOOTER
────────────────────────────── */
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
        pageNumbers.innerHTML += `<button onclick="goToPage(1)" class="page-btn text-xs border px-2.5 py-1.5 rounded text-gray-600 hover:bg-gray-100">1</button>`;
        if (startPage > 2) pageNumbers.innerHTML += `<span class="text-xs text-gray-400 px-1">…</span>`;
    }
    for (let i = startPage; i <= endPage; i++) {
        pageNumbers.innerHTML += `
        <button onclick="goToPage(${i})"
            class="page-btn text-xs border px-2.5 py-1.5 rounded ${i === currentPage ? 'active' : 'text-gray-600 hover:bg-gray-100'}">
            ${i}
        </button>`;
    }
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) pageNumbers.innerHTML += `<span class="text-xs text-gray-400 px-1">…</span>`;
        pageNumbers.innerHTML += `<button onclick="goToPage(${totalPages})" class="page-btn text-xs border px-2.5 py-1.5 rounded text-gray-600 hover:bg-gray-100">${totalPages}</button>`;
    }

    prevBtn.disabled = currentPage <= 1;
    nextBtn.disabled = currentPage >= totalPages;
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
    const start = currentPage * pageSize;
    const end = Math.min(start + pageSize, filteredData.length);
    const extraData = filteredData.slice(start, end);
    const tbody = document.getElementById('tableBody');
    const loaded = tbody.querySelectorAll('tr').length;

    extraData.forEach((p, idx) => {
        const temp = document.createElement('tbody');
        temp.innerHTML = buildRow(p, loaded + idx + 1);
        tbody.appendChild(temp.firstElementChild);
    });

    currentPage++;
    const totalShown = currentPage * pageSize;
    updateFooter(0, Math.min(totalShown, filteredData.length), filteredData.length, Math.ceil(filteredData.length / pageSize), pageSize);
    document.getElementById('paginationInfo').textContent = `Showing 1–${Math.min(totalShown, filteredData.length)} of ${filteredData.length}`;
}

function viewAll() {
    perPageSelect.value = '100';
    perPage = Infinity;
    currentPage = 1;
    renderTable();
}

/* ── INIT ── */
renderTable();