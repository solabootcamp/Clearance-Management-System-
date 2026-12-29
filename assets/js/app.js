document.addEventListener('DOMContentLoaded', function () {

    /* ---------------------------------------------------------
       CONFIRMATION DIALOGS
       --------------------------------------------------------- */
    document.querySelectorAll('[data-confirm]').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!window.confirm(button.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    /* ---------------------------------------------------------
       TOAST NOTIFICATIONS
       --------------------------------------------------------- */
    document.querySelectorAll('[data-toast]').forEach(function (toast) {
        var closeButton = toast.querySelector('[data-toast-close]');
        var timeoutId;

        function closeToast() {
            if (toast.classList.contains('toast-hiding')) {
                return;
            }
            window.clearTimeout(timeoutId);
            toast.classList.add('toast-hiding');
            window.setTimeout(function () {
                toast.remove();
            }, 260);
        }

        if (closeButton) {
            closeButton.addEventListener('click', closeToast);
        }

        timeoutId = window.setTimeout(closeToast, 6000);
    });

    /* ---------------------------------------------------------
       DARK / LIGHT THEME TOGGLE
       --------------------------------------------------------- */
    var themeToggle = document.getElementById('themeToggle');
    function updateThemeButton() {
        if (!themeToggle) return;
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        themeToggle.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        var icon = themeToggle.querySelector('[data-theme-icon]');
        var label = themeToggle.querySelector('[data-theme-label]');
        if (icon) icon.textContent = isDark ? '☀' : '☾';
        if (label) label.textContent = isDark ? 'Light' : 'Dark';
    }
    updateThemeButton();
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            var next = isDark ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            try { localStorage.setItem('wcu-theme', next); } catch (e) {}
            updateThemeButton();
        });
    }

    /* ---------------------------------------------------------
       MOBILE NAV DRAWER
       --------------------------------------------------------- */
    var navToggle = document.getElementById('mobileNavToggle');
    var mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var open = mainNav.classList.toggle('mobile-open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------------------------------------------------------
       COPY TO CLIPBOARD CHIPS
       --------------------------------------------------------- */
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy') || '';
            if (!text || !navigator.clipboard) return;
            navigator.clipboard.writeText(text).then(function () {
                var orig = btn.textContent;
                btn.textContent = 'Copied!';
                window.setTimeout(function () { btn.textContent = orig; }, 1400);
            });
        });
    });

    /* ---------------------------------------------------------
       LIVE TABLE FILTER + STATUS PILLS
       --------------------------------------------------------- */
    document.querySelectorAll('[data-filter-table]').forEach(function (container) {
        var tableId = container.getAttribute('data-filter-table');
        var table = document.getElementById(tableId);
        if (!table) return;

        var searchInput = container.querySelector('[data-table-search]');
        var pills = container.querySelectorAll('[data-filter-value]');
        var countLabel = container.querySelector('[data-match-count]');
        var activeFilter = 'all';

        function applyFilters() {
            var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            var rows = table.querySelectorAll('tbody tr[data-row], tr[data-row]');
            var shown = 0;

            rows.forEach(function (row) {
                var tags = (row.getAttribute('data-filter-tags') || '').toLowerCase().split(/\s+/);
                var matchesFilter = activeFilter === 'all' || tags.indexOf(activeFilter) !== -1;
                var matchesText = query === '' || row.textContent.toLowerCase().indexOf(query) !== -1;
                var visible = matchesFilter && matchesText;
                row.style.display = visible ? '' : 'none';
                if (visible) shown++;
            });

            if (countLabel) {
                countLabel.textContent = shown + ' shown';
            }

            var emptyRow = table.querySelector('[data-dynamic-empty]');
            if (emptyRow) {
                emptyRow.style.display = shown === 0 ? '' : 'none';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        pills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                pills.forEach(function (p) { p.classList.remove('active'); });
                pill.classList.add('active');
                activeFilter = (pill.getAttribute('data-filter-value') || 'all').toLowerCase();
                applyFilters();
            });
        });

        applyFilters();
    });

    /* ---------------------------------------------------------
       SORTABLE TABLE HEADERS
       --------------------------------------------------------- */
    document.querySelectorAll('th[data-sort-key]').forEach(function (th, index) {
        th.addEventListener('click', function () {
            var table = th.closest('table');
            if (!table) return;
            var tbody = table.tBodies[0] || table;
            var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr[data-row]'));
            if (!rows.length) return;

            var colIndex = Array.prototype.indexOf.call(th.parentNode.children, th);
            var currentDir = th.getAttribute('data-sort-dir');
            var nextDir = currentDir === 'asc' ? 'desc' : 'asc';

            th.parentNode.querySelectorAll('th[data-sort-key]').forEach(function (other) {
                other.removeAttribute('data-sort-dir');
            });
            th.setAttribute('data-sort-dir', nextDir);

            rows.sort(function (a, b) {
                var av = (a.children[colIndex] ? a.children[colIndex].textContent : '').trim();
                var bv = (b.children[colIndex] ? b.children[colIndex].textContent : '').trim();
                var an = parseFloat(av.replace(/[^0-9.-]/g, ''));
                var bn = parseFloat(bv.replace(/[^0-9.-]/g, ''));
                var cmp = (!isNaN(an) && !isNaN(bn) && /^[#0-9]/.test(av) && /^[#0-9]/.test(bv))
                    ? (an - bn)
                    : av.localeCompare(bv, undefined, { numeric: true, sensitivity: 'base' });
                return nextDir === 'asc' ? cmp : -cmp;
            });

            rows.forEach(function (r) { tbody.appendChild(r); });
        });
    });

    /* ---------------------------------------------------------
       QUICK JUMP COMMAND PALETTE (Ctrl+K)
       --------------------------------------------------------- */
    var cmdOpenBtn = document.getElementById('cmdOpenBtn');
    var navLinks = Array.prototype.slice.call(document.querySelectorAll('#mainNav a.nav-link'));
    if (navLinks.length) {
        var backdrop = document.createElement('div');
        backdrop.className = 'cmd-backdrop';
        backdrop.setAttribute('role', 'dialog');
        backdrop.setAttribute('aria-modal', 'true');
        backdrop.setAttribute('aria-label', 'Quick Navigation');
        backdrop.innerHTML =
            '<div class="cmd-dialog">' +
                '<div class="cmd-input-wrap">' +
                    '<span aria-hidden="true">⌕</span>' +
                    '<input type="text" id="cmdInput" placeholder="Jump to any page..." autocomplete="off">' +
                    '<button type="button" class="copy-btn" id="cmdCloseBtn">ESC</button>' +
                '</div>' +
                '<div class="cmd-results" id="cmdResults"></div>' +
                '<div class="cmd-footer">' +
                    '<span>Use ↑ ↓ and Enter to navigate</span>' +
                    '<span>WCU Clearance Quick Jump</span>' +
                '</div>' +
            '</div>';
        document.body.appendChild(backdrop);

        var cmdInput = backdrop.querySelector('#cmdInput');
        var cmdResults = backdrop.querySelector('#cmdResults');
        var cmdCloseBtn = backdrop.querySelector('#cmdCloseBtn');
        var selectedIdx = 0;

        var items = navLinks.map(function (a) {
            return {
                label: a.textContent.replace(/\s+/g, ' ').trim(),
                href: a.getAttribute('href'),
                section: 'Navigation'
            };
        });

        function renderCmd(filter) {
            var q = (filter || '').trim().toLowerCase();
            var matched = items.filter(function (it) {
                return q === '' || it.label.toLowerCase().indexOf(q) !== -1;
            });
            selectedIdx = 0;
            if (!matched.length) {
                cmdResults.innerHTML = '<div class="empty" style="padding:18px">No matching pages.</div>';
                return;
            }
            cmdResults.innerHTML = matched.map(function (it, idx) {
                return '<a class="cmd-item' + (idx === 0 ? ' selected' : '') + '" href="' + it.href + '">' +
                    '<span>' + it.label + '</span><small>' + it.section + '</small></a>';
            }).join('');
        }

        function openCmd() {
            backdrop.classList.add('open');
            cmdInput.value = '';
            renderCmd('');
            window.setTimeout(function () { cmdInput.focus(); }, 20);
        }

        function closeCmd() {
            backdrop.classList.remove('open');
        }

        if (cmdOpenBtn) {
            cmdOpenBtn.addEventListener('click', openCmd);
        }
        cmdCloseBtn.addEventListener('click', closeCmd);
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) closeCmd();
        });
        cmdInput.addEventListener('input', function () {
            renderCmd(cmdInput.value);
        });
        cmdInput.addEventListener('keydown', function (e) {
            var links = cmdResults.querySelectorAll('.cmd-item');
            if (!links.length) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                links[selectedIdx].classList.remove('selected');
                selectedIdx = (selectedIdx + 1) % links.length;
                links[selectedIdx].classList.add('selected');
                links[selectedIdx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                links[selectedIdx].classList.remove('selected');
                selectedIdx = (selectedIdx - 1 + links.length) % links.length;
                links[selectedIdx].classList.add('selected');
                links[selectedIdx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter') {
                e.preventDefault();
                links[selectedIdx].click();
            }
        });

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (backdrop.classList.contains('open')) {
                    closeCmd();
                } else {
                    openCmd();
                }
            } else if (e.key === 'Escape' && backdrop.classList.contains('open')) {
                closeCmd();
            }
        });
    }

    /* ---------------------------------------------------------
       PRINT TRIGGER
       --------------------------------------------------------- */
    document.querySelectorAll('[data-print]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            window.print();
        });
    });

});
