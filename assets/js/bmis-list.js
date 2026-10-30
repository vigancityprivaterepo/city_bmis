// List pages: search as you type, 10 rows a page, and CSV export of the rows that match.
// A list is a <table data-list="name">; its toolbar and pager point at it by that name
// (layout/app.php: ui_toolbar, ui_pager). Rows with class "list-skip" are left alone; a page
// with its own filter marks rows data-out and dispatches "list:refresh" on the table.
(function () {
    var PAGE = 10;

    function rows(table) {
        return Array.prototype.filter.call(table.tBodies[0] ? table.tBodies[0].rows : [], function (r) { return !r.classList.contains('list-skip'); });
    }
    function cellText(td) {
        return (td.getAttribute('data-export') || td.innerText || '').replace(/\s+/g, ' ').trim();
    }

    function setup(table) {
        var id = table.getAttribute('data-list');
        var search = document.querySelector('[data-list-search="' + id + '"]');
        var pager = document.querySelector('[data-list-pager="' + id + '"]');
        var page = 0;

        function matching() {
            var q = search ? search.value.trim().toLowerCase() : '';
            // Rows a page's own filter set aside carry data-out (e.g. the residents' age chips).
            return rows(table).filter(function (r) { return !r.hasAttribute('data-out') && (!q || r.textContent.toLowerCase().indexOf(q) !== -1); });
        }
        function draw() {
            var all = rows(table), shown = matching();
            var pages = Math.max(1, Math.ceil(shown.length / PAGE));
            page = Math.min(page, pages - 1);
            all.forEach(function (r) { r.hidden = true; });
            shown.slice(page * PAGE, page * PAGE + PAGE).forEach(function (r) { r.hidden = false; });
            if (!pager) return;
            pager.textContent = '';
            var info = document.createElement('span');
            info.textContent = shown.length
                ? 'Showing ' + (page * PAGE + 1) + ' to ' + Math.min(shown.length, page * PAGE + PAGE) + ' of ' + shown.length
                : 'Nothing matches.';
            pager.appendChild(info);
            if (pages > 1) {
                var box = document.createElement('span');
                box.className = 'pager-buttons';
                [['Previous', -1], ['Next', 1]].forEach(function (b) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-sm btn-outline-secondary';
                    btn.textContent = b[0];
                    btn.disabled = b[1] < 0 ? page === 0 : page >= pages - 1;
                    btn.addEventListener('click', function () { page += b[1]; draw(); });
                    box.appendChild(btn);
                });
                pager.appendChild(box);
            }
        }
        if (search) search.addEventListener('input', function () { page = 0; draw(); });
        table.addEventListener('list:refresh', function () { page = 0; draw(); });
        draw();

        var exportBtn = document.querySelector('[data-list-export="' + id + '"]');
        if (exportBtn) exportBtn.addEventListener('click', function () {
            // Columns marked data-no-export (e.g. the buttons) are left out.
            var heads = Array.prototype.slice.call(table.tHead.rows[0].cells);
            var keep = heads.map(function (th) { return !th.hasAttribute('data-no-export'); });
            var lines = [heads.filter(function (th, i) { return keep[i]; }).map(cellText)];
            matching().forEach(function (r) {
                lines.push(Array.prototype.filter.call(r.cells, function (td, i) { return keep[i]; }).map(cellText));
            });
            var csv = lines.map(function (l) { return l.map(function (v) { return '"' + v.replace(/"/g, '""') + '"'; }).join(','); }).join('\r\n');
            var a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8' }));
            a.download = (exportBtn.getAttribute('data-file') || id) + '.csv';
            document.body.appendChild(a);
            a.click();
            a.remove();
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        // A table that scrolls sideways (.table-responsive) also clips anything taller than
        // itself, so a row's "..." menu ended up cut off inside it with its own scrollbar.
        // Positioned against the window instead, the menu opens over the page.
        document.querySelectorAll('.table-responsive [data-bs-toggle="dropdown"]').forEach(function (b) {
            if (!b.hasAttribute('data-bs-popper-config')) b.setAttribute('data-bs-popper-config', '{"strategy":"fixed"}');
        });
        document.querySelectorAll('table[data-list]').forEach(setup);
        document.querySelectorAll('[data-list-filter]').forEach(function (b) {
            b.addEventListener('click', function () {
                var panel = document.getElementById('filter-' + b.getAttribute('data-list-filter'));
                panel.hidden = !panel.hidden;
                b.setAttribute('aria-expanded', panel.hidden ? 'false' : 'true');
            });
        });
    });
})();
