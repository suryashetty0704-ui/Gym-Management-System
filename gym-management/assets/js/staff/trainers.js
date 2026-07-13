 /* ── State ── */
        let filteredData = [...ALL_TRAINERS];
        let currentPage = 1;
        let perPage = 20;
        let sortAscMap = {};

        /* ── DOM refs ── */
        const searchInput = document.getElementById('searchInput');
        const filterSpec = document.getElementById('filterSpec');
        const filterStatus = document.getElementById('filterStatus');
        const perPageSelect = document.getElementById('perPageSelect');

        /* ================================
           HELPERS
        ================================ */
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

        function showAjaxToast(msg, type = 'success') {
            const t = document.createElement('div');
            t.className = `toast-item ${type}`;
            t.textContent = msg;

            document.getElementById('toastArea').appendChild(t);

            setTimeout(() => {
                t.style.transition = "all 0.3s ease";
                t.style.opacity = "0";
                t.style.transform = "translateY(-10px) scale(0.95)";
                setTimeout(() => t.remove(), 300);
            }, 2500);
        }
        /* ================================
           FILTERS
        ================================ */
        function applyFilters() {
            const search = searchInput.value.toLowerCase().trim();
            const spec = filterSpec.value.toLowerCase();
            const status = filterStatus.value;

            filteredData = ALL_TRAINERS.filter(t => {
                const matchSearch = !search ||
                    (t.staff_name ?? '').toLowerCase().includes(search) ||
                    (t.phone ?? '').toLowerCase().includes(search);
                const matchSpec = !spec ||
                    (t.specialization ?? '').toLowerCase().split(',').map(s => s.trim()).includes(spec);
                const matchStatus = !status || t.status === status;
                return matchSearch && matchSpec && matchStatus;
            });

            currentPage = 1;
            renderTable();
        }

        function resetFilters() {
            searchInput.value = '';
            filterSpec.value = '';
            filterStatus.value = '';
            applyFilters();
        }

        searchInput.addEventListener('input', applyFilters);
        filterSpec.addEventListener('change', applyFilters);
        filterStatus.addEventListener('change', applyFilters);
        perPageSelect.addEventListener('change', () => {
            perPage = perPageSelect.value === '100' ? Infinity : parseInt(perPageSelect.value);
            currentPage = 1;
            renderTable();
        });

        /* ================================
           SORT
        ================================ */
        const SORT_KEYS = ['id', 'staff_name', 'phone', 'experience_year', 'specialization', 'total_members', 'status'];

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

        /* ================================
           RENDER ROW
        ================================ */
        function renderRow(t, sno) {
            const tJson = escHtml(JSON.stringify(t));

            /* Specialization chips */
            const specs = (t.specialization ?? '').split(',').map(s => s.trim()).filter(Boolean);
            let specCell = '-';
            if (specs.length > 0) {
                specCell = `<span class="text-gray-700">${escHtml(specs[0])}</span>`;
                if (specs.length > 1) {
                    specCell += ` <button onclick='openSpecModal(${tJson})'
                    class="text-purple-600 hover:text-purple-800 text-xs font-medium ml-1">
                    +${specs.length - 1} more
                </button>`;
                }
            }

            /* Status badge */
            const statusBadge = t.status === 'Active' ?
                '<span class="text-green-700 text-xs">Active</span>' :
                '<span class="text-gray-500 text-xs">blocked</span>';

            return `
        <tr class="border-t hover:bg-gray-50">
            <td class="px-3 py-2">${sno}</td>
            <td class="px-3 py-2">${escHtml(t.id)}</td>
            <td class="px-2 py-2 "
                ${(t.staff_name?.length > 18) ? `data-tip="${escHtml(t.staff_name)}"` : ''}>
                ${truncStr(t.staff_name, 18)}
            </td>
            <td class="px-2">${escHtml(t.phone)}</td>
            <td class="px-2">${escHtml(t.experience_year)} yrs</td>
            <td class="px-2 whitespace-nowrap">${specCell}</td>
            <td class="px-2">${escHtml(t.total_members)}</td>
            <td class="px-2">${statusBadge}</td>
            <td class="px-2 space-x-2 whitespace-nowrap py-2">
                <button onclick='openEditModal(${tJson})'
                        class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>
                <button onclick="openDeleteModal(${escHtml(t.id)}, '${escHtml(t.staff_name)}')"
                        class="text-red-500 hover:text-red-700 text-xs font-medium">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            </td>
        </tr>`;
        }

        /* ================================
           RENDER TABLE
        ================================ */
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

            rowCountEl.textContent = total + ' trainer' + (total !== 1 ? 's' : '');

            if (total === 0) {
                tbody.innerHTML = '';
                noResults.classList.remove('hidden');
                updateFooter(0, 0, 0, 0, 0);
                return;
            }
            noResults.classList.add('hidden');
            tbody.innerHTML = pageData.map((t, idx) => renderRow(t, start + idx + 1)).join('');
            updateFooter(start, end, total, totalPages, pageSize);
        }

        /* ================================
           FOOTER / PAGINATION
        ================================ */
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
            extra.forEach((t, idx) => {
                tbody.insertAdjacentHTML('beforeend', renderRow(t, loaded + idx + 1));
            });
            currentPage++;
            const totalShown = Math.min(currentPage * pageSize, filteredData.length);
            document.getElementById('paginationInfo').textContent =
                `Showing 1–${totalShown} of ${filteredData.length}`;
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

        /* ================================
           EDIT MODAL
        ================================ */
        function openEditModal(t) {
            document.getElementById('edit_id').value = t.id;
            document.getElementById('e_name').value = t.staff_name ?? '';
            document.getElementById('e_phone').value = t.phone ?? '';
            document.getElementById('e_exp').value = t.experience_year ?? '';
            document.getElementById('e_spec').value = t.specialization ?? '';
            document.getElementById(t.status === 'Active' ? 'editStatusActive' : 'editStatusInactive').checked = true;
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }

        document.getElementById('saveEditBtn').addEventListener('click', async () => {
            const id = document.getElementById('edit_id').value;
            const status = document.querySelector('input[name="e_status"]:checked')?.value ?? 'Active';
            const fd = new FormData();
            fd.append('id', id);
            fd.append('name', document.getElementById('e_name').value);
            fd.append('phone', document.getElementById('e_phone').value);
            fd.append('experience_year', document.getElementById('e_exp').value);
            fd.append('specialization', document.getElementById('e_spec').value);
            fd.append('status', status);

            try {
                const res = await fetch('../../actions/trainers/update-trainer.php', {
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

                if (r && r.status) {
                    showAjaxToast('Trainer updated successfully!', 'success');
                    closeEditModal();
                    setTimeout(() => location.reload(), 900);
                } else {
                    showAjaxToast(r?.message || 'Update failed', 'error');
                }
            } catch {
                showAjaxToast('Server error', 'error');
            }
        });

        /* ================================
           DELETE MODAL
        ================================ */
        let _deleteId = null;

        function openDeleteModal(id, name) {
            _deleteId = id;
            document.getElementById('deleteTrainerName').textContent = name;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
            try {
                const res = await fetch('../../actions/trainers/delete-trainer.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id=' + _deleteId
                });
                const text = await res.text();
                let r;
                try {
                    r = JSON.parse(text);
                } catch {
                    r = null;
                }
                const ok = r?.status;
                showAjaxToast(ok ? 'Trainer deleted.' : (r?.message || 'Delete failed'), ok ? 'success' : 'error');
                closeDeleteModal();
                if (ok) setTimeout(() => location.reload(), 600);
            } catch {
                showAjaxToast('Server error', 'error');
                closeDeleteModal();
            }
        });

        /* ================================
           SPECIALIZATION MODAL
        ================================ */
        function openSpecModal(t) {
            const specs = (t.specialization ?? '').split(',').map(s => s.trim()).filter(Boolean);
            document.getElementById('specContent').innerHTML = specs
                .map(s => `<span class="bg-purple-50 text-purple-700 px-2 py-1 rounded text-xs font-medium">${escHtml(s)}</span>`)
                .join('');
            document.getElementById('specModal').classList.remove('hidden');
            document.getElementById('specModal').classList.add('flex');
        }

        function closeSpecModal() {
            document.getElementById('specModal').classList.add('hidden');
            document.getElementById('specModal').classList.remove('flex');
        }

        /* ── Boot ── */
        renderTable();