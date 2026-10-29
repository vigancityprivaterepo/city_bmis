// Special Projects pages (Projects, Youth plan, Procurement plan): the add/edit popup,
// the delete confirmation and the filters that reload the page when changed.
var ProjectsPage = (function () {
    function modal(id) {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
    }

    // Fill every named field of the form from v (radios by value).
    function fill(form, v) {
        Array.prototype.forEach.call(form.elements, function (el) {
            if (!el.name || el.name === 'token' || el.name === 'action' || !(el.name in v)) return;
            if (el.type === 'radio') el.checked = el.value === v[el.name];
            else el.value = v[el.name];
        });
    }

    function init(opts) {
        var form = document.getElementById('editForm');
        var cform = document.getElementById('confirmForm');
        var noun = opts.noun;

        // Clear every field, then apply the defaults (current year, fund...), then the row.
        function open(v) {
            var editing = v.id && String(v.id) !== '0';
            var blank = {};
            Array.prototype.forEach.call(form.elements, function (el) { if (el.name) blank[el.name] = ''; });
            fill(form, Object.assign(blank, opts.defaults, v));
            document.getElementById('editTitle').textContent = (editing ? 'Edit ' : 'Add ') + noun;
            document.getElementById('saveBtn').textContent = editing ? 'Save changes' : 'Add';
            if (opts.onOpen) opts.onOpen(form);
            modal('editModal').show();
        }

        document.getElementById('editModal').addEventListener('shown.bs.modal', function () {
            var first = form.querySelector('input:not([type=hidden]), select, textarea');
            if (first) first.focus();
        });
        document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
            var err = form.querySelector('.modal-body > .alert');
            if (err) err.remove();
        });

        document.addEventListener('click', function (ev) {
            var b = ev.target.closest('button');
            if (!b) return;
            if (b.classList.contains('js-edit')) {
                open(b.dataset.row ? JSON.parse(b.dataset.row) : {});
            } else if (b.classList.contains('js-delete')) {
                cform.elements.id.value = b.dataset.id;
                document.getElementById('confirmText').textContent = 'Delete the ' + noun + ' "' + b.dataset.name + '"?';
                modal('confirmModal').show();
            }
        });

        var filter = document.getElementById('filterForm');
        if (filter) {
            filter.querySelectorAll('select').forEach(function (s) {
                s.addEventListener('change', function () { filter.submit(); });
            });
        }

        if (opts.reopen) open(opts.reopen);
    }

    return { init: init };
})();
