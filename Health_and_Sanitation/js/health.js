// Health & Sanitation: the "Give medicine" popup (shared by Medicines and Records)
// and clearing a server error from any popup once it is closed.
var HealthGive = (function () {
    function today() {
        var d = new Date();
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }

    // v: {id, drug, resident, qty, date}
    function open(v) {
        var form = document.getElementById('giveForm');
        if (!form) return;
        var f = form.elements;
        var editing = v.id && v.id !== '0';
        f.id.value = v.id || '0';
        f.drug.value = v.drug || '';
        f.resident.value = v.resident || '';
        f.qty.value = v.qty || '';
        f.date.value = v.date || today();
        document.getElementById('giveTitle').textContent = editing ? 'Edit medicine given' : 'Give medicine';
        document.getElementById('giveSave').textContent = editing ? 'Save changes' : 'Save';
        form.dataset.focus = f.drug.value ? 'resident' : 'drug';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('giveModal')).show();
    }

    document.addEventListener('shown.bs.modal', function (ev) {
        var form = ev.target.querySelector('form');
        if (form && form.getAttribute('id') === 'giveForm') form.elements[form.dataset.focus].focus();
        else if (form) {
            var first = form.querySelector('input:not([type=hidden]):not([readonly]), select, textarea');
            if (first) first.focus();
        }
    });
    document.addEventListener('hidden.bs.modal', function (ev) {
        var err = ev.target.querySelector('.modal-body > .alert');
        if (err) err.remove();
    });

    return { open: open };
})();
