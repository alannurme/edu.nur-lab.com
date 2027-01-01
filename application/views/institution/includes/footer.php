<footer class="inst-footer">
    &copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.
</footer>
<script>
(function() {
    function cascadeSelect(target, classId) {
        if (!target) return;
        var opts = Array.prototype.slice.call(target.options);
        var hasDataClass = opts.some(function(o) { return o.hasAttribute('data-class') && o.getAttribute('data-class') !== ''; });
        if (!hasDataClass) return;

        var selectedStillValid = false;
        var firstVisibleVal = null;

        opts.forEach(function(opt) {
            var dc = opt.getAttribute('data-class');
            if (!dc) {
                // Keep placeholder / "All" option visible
                opt.hidden = false;
                opt.disabled = false;
                opt.style.display = '';
                return;
            }
            var show = (!classId) ? false : (String(dc) === String(classId));
            opt.hidden = !show;
            opt.disabled = !show;
            opt.style.display = show ? '' : 'none';
            if (show) {
                if (firstVisibleVal === null) firstVisibleVal = opt.value;
                if (opt.selected) selectedStillValid = true;
            }
        });

        if (!classId) {
            // If no class chosen, keep empty placeholder selected (never show duplicate A, B or Bangla x7)
            var emptyOpt = opts.find(function(o) { return o.value === ''; });
            if (emptyOpt) {
                target.value = '';
            }
        } else if (!selectedStillValid) {
            var emptyOpt2 = opts.find(function(o) { return o.value === ''; });
            if (emptyOpt2) {
                target.value = '';
            } else if (firstVisibleVal !== null) {
                target.value = firstVisibleVal;
            }
        }
    }

    function applyFormCascade(form) {
        if (!form) return;
        var cls = form.querySelector('select[name="class_id"], select[name="from_class_id"]');
        if (!cls) return;
        var cid = cls.value || '';
        form.querySelectorAll('select[name="section_id"], select[name="subject_id"], select[name="from_section_id"]').forEach(function(sel) {
            cascadeSelect(sel, cid);
        });
    }

    function initAllCascades() {
        document.querySelectorAll('form').forEach(function(form) {
            var cls = form.querySelector('select[name="class_id"], select[name="from_class_id"]');
            if (!cls) return;
            applyFormCascade(form);
            if (!cls.dataset.cascadeBound) {
                cls.dataset.cascadeBound = '1';
                cls.addEventListener('change', function() {
                    applyFormCascade(form);
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAllCascades);
    } else {
        initAllCascades();
    }
    window.reapplyClassCascades = initAllCascades;
})();
</script>
<style>
    /* Global Sticky Table Headers & Universal List Toolbar */
    .uni-table-scroll {
        max-height: 70vh;
        overflow: auto;
        position: relative;
    }
    .uni-table-scroll table thead th,
    .table-responsive table thead th,
    .table-responsive-box table thead th {
        position: sticky;
        top: 0;
        z-index: 9;
        background: #f8fafc;
        box-shadow: 0 1px 0 #e2e8f0;
    }
    .uni-list-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px 10px 0 0;
        font-size: 12.5px;
    }
    .uni-list-toolbar-left, .uni-list-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .uni-tb-input, .uni-tb-select {
        height: 32px;
        padding: 4px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        font-size: 12px;
        color: #0f172a;
    }
    .uni-tb-btn {
        height: 32px;
        padding: 0 11px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #1e293b;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .uni-tb-btn:hover { background: #f1f5f9; }
    .uni-tb-btn-danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
        display: none;
    }
    .uni-tb-btn-danger:hover { background: #fee2e2; }
    .uni-pager-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 10px 10px;
        font-size: 12px;
        color: #475569;
    }
    .uni-pager-btns {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .uni-pager-btn {
        min-width: 28px;
        height: 28px;
        padding: 0 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .uni-pager-btn.active {
        background: #f59e0b;
        border-color: #f59e0b;
        color: #fff;
    }
    .uni-pager-btn:disabled { opacity: 0.45; cursor: not-allowed; }
    @media print {
        .uni-list-toolbar, .uni-pager-bar, .uni-cb-cell { display: none !important; }
        .uni-table-scroll { max-height: none !important; overflow: visible !important; }
    }
</style>
<script>
(function() {
    function csvEscape(v) {
        var s = String(v == null ? '' : v).replace(/\s+/g, ' ').trim();
        if (/[",\n\r]/.test(s)) return '"' + s.replace(/"/g, '""') + '"';
        return s;
    }

    function enhanceTable(table) {
        if (!table || table.dataset.uniEnhanced) return;
        if (table.classList.contains('no-auto-enhance')) return;
        if (table.closest('.modal, .modal-overlay, .custom-modal-backdrop, #singleTeacherPrintRoot, .teacher-card-body')) return;
        if (table.querySelector('table')) return; // skip layout/nested tables
        var thead = table.querySelector('thead');
        var tbody = table.querySelector('tbody');
        if (!thead || !tbody) return;
        var allRows = Array.prototype.slice.call(tbody.querySelectorAll(':scope > tr'));
        // Skip empty-state single row or very tiny tables
        if (allRows.length < 5) return;
        if (allRows.some(function(r) { return r.querySelector('td[colspan]'); }) && allRows.length <= 2) return;

        table.dataset.uniEnhanced = '1';

        // Enable sticky scroll container
        var wrap = table.parentElement;
        if (wrap && allRows.length > 10) {
            wrap.classList.add('uni-table-scroll');
        }

        // Skip duplicate bulk checkboxes if table already has checkboxes
        var hasOwnChecks = !!tbody.querySelector('input[type="checkbox"]');
        var hasDelForms = allRows.some(function(r) {
            return !!r.querySelector('form input[name="action"][value="delete"]');
        });
        var addBulk = (!hasOwnChecks && hasDelForms);

        if (addBulk) {
            var hRow = thead.querySelector('tr');
            if (hRow) {
                var th = document.createElement('th');
                th.className = 'uni-cb-cell';
                th.style.width = '36px';
                th.style.textAlign = 'center';
                th.innerHTML = '<input type="checkbox" class="uni-select-all" title="Select all visible">';
                hRow.insertBefore(th, hRow.firstChild);
            }
            allRows.forEach(function(r) {
                var td = document.createElement('td');
                td.className = 'uni-cb-cell';
                td.style.textAlign = 'center';
                var delForm = r.querySelector('form input[name="action"][value="delete"]');
                td.innerHTML = delForm ? '<input type="checkbox" class="uni-row-check">' : '';
                r.insertBefore(td, r.firstChild);
            });
        }

        var state = { query: '', page: 1, pageSize: 50 };

        // Toolbar (context-aware search placeholder)
        var pathLower = (window.location.pathname || '').toLowerCase();
        var isPersonList = /student|admission|parent|guardian|fees|invoice|due|attendance|mark|promotion|employee|staff|alumni|birthday|enquiry|visitor|call_log/.test(pathLower);
        var searchPlaceholder = isPersonList ? 'Search Bangla / English / phone / roll...' : 'Search...';
        var bar = document.createElement('div');
        bar.className = 'uni-list-toolbar';
        bar.innerHTML =
            '<div class="uni-list-toolbar-left">' +
                '<input type="search" class="uni-tb-input uni-search" placeholder="' + searchPlaceholder + '" style="min-width:220px;">' +
                '<select class="uni-tb-select uni-pagesize" title="Rows per page">' +
                    '<option value="25">25 / page</option>' +
                    '<option value="50" selected>50 / page</option>' +
                    '<option value="100">100 / page</option>' +
                    '<option value="200">200 / page</option>' +
                    '<option value="999999">All</option>' +
                '</select>' +
            '</div>' +
            '<div class="uni-list-toolbar-right">' +
                (addBulk ? '<button type="button" class="uni-tb-btn uni-tb-btn-danger uni-bulk-del"><i class="fa-solid fa-trash-can"></i> Delete Selected (<span class="uni-sel-cnt">0</span>)</button>' : '') +
                '<button type="button" class="uni-tb-btn uni-export-csv"><i class="fa-solid fa-file-csv" style="color:#059669;"></i> Export CSV</button>' +
                '<button type="button" class="uni-tb-btn uni-export-xls"><i class="fa-solid fa-file-excel" style="color:#15803d;"></i> Excel</button>' +
                '<button type="button" class="uni-tb-btn uni-print-btn"><i class="fa-solid fa-print" style="color:#475569;"></i> Print / PDF</button>' +
            '</div>';

        var pager = document.createElement('div');
        pager.className = 'uni-pager-bar';

        var host = wrap || table;
        host.parentNode.insertBefore(bar, host);
        if (host.nextSibling) {
            host.parentNode.insertBefore(pager, host.nextSibling);
        } else {
            host.parentNode.appendChild(pager);
        }

        function getFilteredRows() {
            var q = state.query.toLowerCase().trim();
            if (!q) return allRows;
            return allRows.filter(function(r) {
                return (r.textContent || '').toLowerCase().indexOf(q) !== -1;
            });
        }

        function updateBulkBtn() {
            if (!addBulk) return;
            var checked = allRows.filter(function(r) {
                var cb = r.querySelector('.uni-row-check');
                return cb && cb.checked;
            });
            var btn = bar.querySelector('.uni-bulk-del');
            var cnt = bar.querySelector('.uni-sel-cnt');
            if (cnt) cnt.textContent = checked.length;
            if (btn) btn.style.display = checked.length > 0 ? 'inline-flex' : 'none';
        }

        function render() {
            var filtered = getFilteredRows();
            var total = filtered.length;
            var ps = state.pageSize;
            var totalPages = Math.max(1, Math.ceil(total / ps));
            if (state.page > totalPages) state.page = totalPages;
            var start = (state.page - 1) * ps;
            var end = Math.min(total, start + ps);

            allRows.forEach(function(r) { r.style.display = 'none'; });
            filtered.slice(start, end).forEach(function(r) { r.style.display = ''; });

            var showStart = total > 0 ? (start + 1) : 0;
            var info = '<span>Showing <strong>' + showStart + '–' + end + '</strong> of <strong>' + total + '</strong>' + (total !== allRows.length ? ' (filtered from ' + allRows.length + ')' : '') + '</span>';
            var btns = '<div class="uni-pager-btns">';
            btns += '<button type="button" class="uni-pager-btn" data-p="' + (state.page - 1) + '"' + (state.page <= 1 ? ' disabled' : '') + '>&laquo;</button>';
            var pStart = Math.max(1, state.page - 2);
            var pEnd = Math.min(totalPages, state.page + 2);
            for (var p = pStart; p <= pEnd; p++) {
                btns += '<button type="button" class="uni-pager-btn' + (p === state.page ? ' active' : '') + '" data-p="' + p + '">' + p + '</button>';
            }
            btns += '<button type="button" class="uni-pager-btn" data-p="' + (state.page + 1) + '"' + (state.page >= totalPages ? ' disabled' : '') + '>&raquo;</button>';
            btns += '</div>';
            pager.innerHTML = totalPages > 1 ? (info + btns) : info;

            pager.querySelectorAll('.uni-pager-btn').forEach(function(b) {
                b.addEventListener('click', function() {
                    var np = parseInt(b.getAttribute('data-p'), 10);
                    if (!isNaN(np) && np >= 1 && np <= totalPages) {
                        state.page = np;
                        render();
                    }
                });
            });
            updateBulkBtn();
        }

        var searchInput = bar.querySelector('.uni-search');
        searchInput.addEventListener('input', function() {
            state.query = searchInput.value;
            state.page = 1;
            render();
        });

        var pageSizeSel = bar.querySelector('.uni-pagesize');
        pageSizeSel.addEventListener('change', function() {
            state.pageSize = parseInt(pageSizeSel.value, 10) || 50;
            state.page = 1;
            render();
        });

        bar.querySelector('.uni-export-csv').addEventListener('click', function() {
            var filtered = getFilteredRows();
            var headerCells = Array.prototype.slice.call(thead.querySelectorAll('tr:first-child th')).filter(function(th) {
                return !th.classList.contains('uni-cb-cell') && (th.textContent || '').trim().toLowerCase() !== 'action' && (th.textContent || '').trim().toLowerCase() !== 'actions';
            });
            var skipIdx = {};
            Array.prototype.slice.call(thead.querySelectorAll('tr:first-child th')).forEach(function(th, i) {
                var txt = (th.textContent || '').trim().toLowerCase();
                if (th.classList.contains('uni-cb-cell') || txt === 'action' || txt === 'actions') skipIdx[i] = true;
            });
            var lines = [headerCells.map(function(th) { return csvEscape(th.textContent); }).join(',')];
            filtered.forEach(function(r) {
                var tds = Array.prototype.slice.call(r.querySelectorAll(':scope > td'));
                var vals = [];
                tds.forEach(function(td, i) {
                    if (skipIdx[i]) return;
                    vals.push(csvEscape(td.textContent));
                });
                lines.push(vals.join(','));
            });
            var blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = (document.title || 'export').toLowerCase().replace(/[^a-z0-9]+/g, '_') + '.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(function() { URL.revokeObjectURL(url); }, 1000);
        });

        bar.querySelector('.uni-print-btn').addEventListener('click', function() {
            var filtered = getFilteredRows();
            var prev = allRows.map(function(r) { return r.style.display; });
            allRows.forEach(function(r) { r.style.display = 'none'; });
            filtered.forEach(function(r) { r.style.display = ''; });
            window.print();
            allRows.forEach(function(r, i) { r.style.display = prev[i]; });
        });

        var xlsBtn = bar.querySelector('.uni-export-xls');
        if (xlsBtn) {
            xlsBtn.addEventListener('click', function() {
                var filtered = getFilteredRows();
                var clone = document.createElement('table');
                clone.appendChild(thead.cloneNode(true));
                var nb = document.createElement('tbody');
                filtered.forEach(function(r) { nb.appendChild(r.cloneNode(true)); });
                clone.appendChild(nb);
                clone.querySelectorAll('.uni-cb-cell, input, button, form').forEach(function(el) { el.remove(); });
                var html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body>' + clone.outerHTML + '</body></html>';
                var blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
                var a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = (document.title || 'export').replace(/[^a-z0-9_-]/gi, '_') + '.xls';
                a.click();
            });
        }

        if (addBulk) {
            var selAll = thead.querySelector('.uni-select-all');
            if (selAll) {
                selAll.addEventListener('change', function() {
                    var filtered = getFilteredRows();
                    var start = (state.page - 1) * state.pageSize;
                    var end = Math.min(filtered.length, start + state.pageSize);
                    filtered.slice(start, end).forEach(function(r) {
                        var cb = r.querySelector('.uni-row-check');
                        if (cb) cb.checked = selAll.checked;
                    });
                    updateBulkBtn();
                });
            }
            tbody.addEventListener('change', function(e) {
                if (e.target && e.target.classList.contains('uni-row-check')) updateBulkBtn();
            });
            var bulkBtn = bar.querySelector('.uni-bulk-del');
            if (bulkBtn) {
                bulkBtn.addEventListener('click', function() {
                    var forms = [];
                    allRows.forEach(function(r) {
                        var cb = r.querySelector('.uni-row-check');
                        if (cb && cb.checked) {
                            var delInput = r.querySelector('form input[name="action"][value="delete"]');
                            if (delInput && delInput.form) forms.push(delInput.form);
                        }
                    });
                    if (!forms.length) return;
                    var typed = prompt('মোট ' + forms.length + ' টি রেকর্ড স্থায়ীভাবে মুছে ফেলা হবে!\nনিশ্চিত করতে DELETE লিখুন:');
                    if (typed === null || typed.trim().toUpperCase() !== 'DELETE') return;
                    bulkBtn.disabled = true;
                    bulkBtn.textContent = 'Deleting...';
                    var idx = 0;
                    function next() {
                        if (idx >= forms.length) {
                            window.location.reload();
                            return;
                        }
                        var f = forms[idx++];
                        fetch(f.action || window.location.href, {
                            method: 'POST',
                            body: new FormData(f),
                            credentials: 'same-origin'
                        }).then(next).catch(next);
                    }
                    next();
                });
            }
        }

        render();
    }

    function initUniversalListTools() {
        document.querySelectorAll('table').forEach(enhanceTable);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUniversalListTools);
    } else {
        initUniversalListTools();
    }
})();
</script>

<!-- Global Mobile Touch-Friendly CSS & Inline Validation + Bangla/English Toggle -->
<style>
@media (max-width: 768px) {
    .table-responsive, .uni-table-scroll, .table-responsive-box { overflow-x: auto !important; -webkit-overflow-scrolling: touch; }
    button, .btn, .btn-pay-action, .btn-compose-primary, .btn-action-outline { min-height: 40px; }
    input[type="checkbox"], input[type="radio"] { transform: scale(1.2); }
}
.edu-inline-err { color: #dc2626; font-size: 11px; font-weight: 700; margin-top: 3px; display: block; }
</style>
<script>
(function() {
    // 1. Instant inline field validation on blur for required inputs
    document.addEventListener('blur', function(e) {
        const el = e.target;
        if (!el || !el.hasAttribute || !el.hasAttribute('required')) return;
        if (el.type === 'hidden' || el.disabled) return;
        let msg = el.parentNode ? el.parentNode.querySelector('.edu-inline-err') : null;
        if (!String(el.value || '').trim()) {
            el.style.borderColor = '#dc2626';
            if (!msg && el.parentNode) {
                msg = document.createElement('span');
                msg.className = 'edu-inline-err';
                msg.textContent = (localStorage.getItem('edu_lang') === 'bn') ? 'এই ঘরটি আবশ্যক' : 'This field is required';
                el.parentNode.appendChild(msg);
            }
        } else {
            el.style.borderColor = '';
            if (msg) msg.remove();
        }
    }, true);

    // 2. Global Bangla / English UI Label Toggle
    const BN_MAP = {
        'Dashboard': 'ড্যাশবোর্ড', 'Students': 'শিক্ষার্থী', 'Student List': 'শিক্ষার্থী তালিকা',
        'Admission': 'ভর্তি', 'Attendance': 'হাজিরা', 'Examination': 'পরীক্ষা', 'Homework': 'হোমওয়ার্ক',
        'Library': 'লাইব্রেরি', 'Inventory': 'ইনভেন্টরি', 'Reports': 'রিপোর্ট', 'Settings': 'সেটিংস',
        'Save': 'সংরক্ষণ করুন', 'Cancel': 'বাতিল', 'Delete': 'মুছে ফেলুন', 'Edit': 'সম্পাদনা',
        'Print': 'প্রিন্ট', 'Search': 'খুঁজুন', 'Export CSV': 'এক্সপোর্ট CSV', 'Logout': 'লগআউট',
        'Supervision': 'তত্ত্বাবধান', 'Hostel': 'হোস্টেল', 'Transport': 'পরিবহন',
        'Human Resource': 'মানবসম্পদ (HR)', 'Accounting': 'হিসাবরক্ষণ', 'Communication': 'যোগাযোগ'
    };
    function applyLang(lang) {
        document.querySelectorAll('.menu-link span, .submenu-link, button, th, .page-title').forEach(el => {
            if (!el.dataset.origText) {
                if (el.children.length === 0 && el.textContent.trim()) el.dataset.origText = el.textContent.trim();
            }
            const orig = el.dataset.origText;
            if (!orig) return;
            if (lang === 'bn' && BN_MAP[orig]) el.textContent = BN_MAP[orig];
            else if (lang === 'en') el.textContent = orig;
        });
    }
    document.addEventListener('DOMContentLoaded', function() {
        const cur = localStorage.getItem('edu_lang') || 'en';
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'no-print';
        btn.style.cssText = 'position:fixed;left:18px;bottom:18px;z-index:9990;background:#0f172a;color:#fff;border:1px solid #334155;padding:7px 13px;border-radius:20px;font-size:12px;font-weight:800;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.2);';
        btn.textContent = cur === 'bn' ? 'বাংলা / EN' : 'EN / বাংলা';
        btn.onclick = () => {
            const nxt = (localStorage.getItem('edu_lang') || 'en') === 'bn' ? 'en' : 'bn';
            localStorage.setItem('edu_lang', nxt);
            btn.textContent = nxt === 'bn' ? 'বাংলা / EN' : 'EN / বাংলা';
            applyLang(nxt);
        };
        document.body.appendChild(btn);
        if (cur === 'bn') applyLang('bn');
    });

    // 3. Global Bulletproof Class -> Section / Subject Cascade (physically removes non-matching options & deduplicates when no class selected)
    (function initGlobalCascade() {
        const masterMap = new WeakMap();
        function saveMaster(sel) {
            if (!masterMap.has(sel)) {
                const items = Array.from(sel.options).map(o => ({
                    value: o.value,
                    text: o.text,
                    cls: (o.getAttribute('data-class') || o.dataset.class || '').trim(),
                    selected: o.selected
                }));
                masterMap.set(sel, items);
            }
            return masterMap.get(sel);
        }
        function rebuild(sel, classId) {
            const items = saveMaster(sel);
            const hasAnyClass = items.some(it => it.value !== '' && it.cls !== '');
            if (!hasAnyClass) return;
            const prevVal = sel.value;
            const frag = document.createDocumentFragment();
            const seenNames = new Set();
            let restored = false;

            items.forEach(it => {
                if (it.value === '') {
                    const o = document.createElement('option');
                    o.value = ''; o.text = it.text;
                    frag.appendChild(o);
                    return;
                }
                if (classId) {
                    if (it.cls !== '' && it.cls !== String(classId)) return; // physically excluded!
                } else {
                    const key = it.text.trim().toLowerCase();
                    if (seenNames.has(key)) return; // deduplicate when no class selected!
                    seenNames.add(key);
                }
                const o = document.createElement('option');
                o.value = it.value;
                o.text = it.text;
                if (it.cls) o.setAttribute('data-class', it.cls);
                if (it.value === prevVal) { o.selected = true; restored = true; }
                frag.appendChild(o);
            });
            sel.innerHTML = '';
            sel.appendChild(frag);
            if (!restored) sel.selectedIndex = 0;
        }
        function applyInScope(scope) {
            const clsSel = scope.querySelector('select[name="class_id"], select[name="class_id[]"]');
            const cid = clsSel ? String(clsSel.value || '') : '';
            scope.querySelectorAll('select[name="section_id"], select[name="subject_id"]').forEach(sel => rebuild(sel, cid));
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(f => {
                applyInScope(f);
                const clsSel = f.querySelector('select[name="class_id"]');
                if (clsSel) clsSel.addEventListener('change', () => applyInScope(f));
            });
        });

        // Universal CSRF safety net for all POST forms (including dynamically injected JS forms)
        (function() {
            const csrfName = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
            const csrfHash = <?php echo json_encode($this->security->get_csrf_hash()); ?>;
            function injectCsrf(form) {
                if (!form || !form.tagName || form.tagName.toLowerCase() !== 'form') return;
                if ((form.getAttribute('method') || '').toUpperCase() !== 'POST') return;
                if (form.querySelector('input[name="' + csrfName + '"]')) return;
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = csrfName;
                inp.value = csrfHash;
                form.appendChild(inp);
            }
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('form').forEach(injectCsrf);
            });
            document.addEventListener('submit', function(e) {
                injectCsrf(e.target);
            }, true);
        })();
    })();
})();
</script>
