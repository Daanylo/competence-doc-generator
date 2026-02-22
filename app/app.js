const richEditors = new Map();

document.addEventListener('DOMContentLoaded', () => {
    initRichEditors();
    initKpiButtons();
    initCompetenceCells();
    initSaveNotification();
    initFormSubmit();
    initTabs();
});

function initRichEditors() {
    document.querySelectorAll('textarea.rich-field').forEach(initEditorOn);
}

function initEditorOn(textarea) {
    if (textarea.dataset.quillInit) return;
    textarea.dataset.quillInit = '1';

    const minimal = textarea.classList.contains('rich-field-minimal');

    const wrapper = document.createElement('div');
    wrapper.className = 'quill-wrapper';
    textarea.parentNode.insertBefore(wrapper, textarea);
    textarea.style.display = 'none';

    const editorDiv = document.createElement('div');
    wrapper.appendChild(editorDiv);

    const toolbar = minimal
        ? [
            ['bold', 'italic', 'underline'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link', 'clean']
          ]
        : [
            [{ header: [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link', 'image', 'blockquote'],
            ['clean']
          ];

    const quill = new Quill(editorDiv, {
        theme: 'snow',
        placeholder: textarea.placeholder || '',
        modules: { toolbar }
    });

    const stored = textarea.value.trim();
    if (stored) {
        if (stored.includes('<') && stored.includes('>')) {
            quill.clipboard.dangerouslyPasteHTML(stored);
        } else {
            quill.setText(stored);
        }
    }

    richEditors.set(textarea, quill);
}

function syncRichEditors() {
    richEditors.forEach((quill, textarea) => {
        const html = quill.root.innerHTML;
        textarea.value = (html === '<p><br></p>' || html === '<p></p>') ? '' : html;
    });
}

function initKpiButtons() {
    const container = document.getElementById('kpiContainer');
    const addBtn = document.getElementById('addKpi');
    if (!addBtn || !container) return;

    addBtn.addEventListener('click', () => {
        const entries = container.querySelectorAll('.kpi-entry');
        const idx = entries.length;
        const entry = createKpiEntry(idx);
        container.appendChild(entry);
        entry.querySelectorAll('textarea.rich-field').forEach(initEditorOn);
        renumberKpis();
    });

    container.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-kpi')) {
            e.target.closest('.kpi-entry').remove();
            renumberKpis();
        }
    });
}

function createKpiEntry(idx) {
    const div = document.createElement('div');
    div.className = 'kpi-entry';
    div.innerHTML = `
        <div class="kpi-entry-header">
            <strong>KPI #${idx + 1}</strong>
            <label class="checkbox-label">
                <input type="checkbox" name="kpi[${idx}][is_professional_dev]" value="1">
                Professional Development
            </label>
            <button type="button" class="btn btn-danger btn-sm remove-kpi">Remove</button>
        </div>
        <div class="form-row">
            <div class="form-group flex-1">
                <label>KPI Code</label>
                <input type="text" name="kpi[${idx}][kpi_code]" placeholder="e.g. H. Analyse 2">
            </div>
            <div class="form-group flex-1">
                <label>Rating</label>
                <input type="text" name="kpi[${idx}][rating]" placeholder="e.g. G, S, O">
            </div>
        </div>
        <div class="form-group">
            <label>KPI Description</label>
            <textarea name="kpi[${idx}][kpi_description]" class="rich-field rich-field-minimal" rows="3" placeholder="Describe the KPI..."></textarea>
        </div>
        <div class="form-group">
            <label>Proof / Assignments</label>
            <textarea name="kpi[${idx}][proof_text]" class="rich-field rich-field-minimal" rows="3" placeholder="Describe proof..."></textarea>
        </div>
        <div class="form-group">
            <label>Proof Links (one per line)</label>
            <textarea name="kpi[${idx}][proof_links]" rows="2" placeholder="https://..."></textarea>
        </div>
    `;
    return div;
}

function renumberKpis() {
    const entries = document.querySelectorAll('#kpiContainer .kpi-entry');
    entries.forEach((entry, idx) => {
        const header = entry.querySelector('.kpi-entry-header strong');
        if (header) header.textContent = `KPI #${idx + 1}`;

        entry.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace(/kpi\[\d+\]/, `kpi[${idx}]`);
        });
    });
}

function initSaveNotification() {
    const params = new URLSearchParams(window.location.search);
    if (params.has('saved')) {
        const alert = document.createElement('div');
        alert.className = 'alert alert-success';
        alert.style.position = 'fixed';
        alert.style.top = '70px';
        alert.style.right = '20px';
        alert.style.zIndex = '100';
        alert.style.boxShadow = '0 4px 12px rgba(0,0,0,0.3)';

        if (params.has('version')) {
            alert.textContent = `Saved! Version ${params.get('version')} created.`;
        } else {
            alert.textContent = 'Saved successfully!';
        }

        document.body.appendChild(alert);
        setTimeout(() => alert.remove(), 3000);

        const url = new URL(window.location);
        url.searchParams.delete('saved');
        url.searchParams.delete('version');
        history.replaceState(null, '', url);
    }
}

function initFormSubmit() {
    const form = document.getElementById('editForm');
    if (!form) return;

    function doSubmit(overwrite) {
        syncRichEditors();

        const saveBtn = form.querySelector('button[type="submit"]');
        if (saveBtn) saveBtn.disabled = true;

        const formData = new FormData(form);
        if (overwrite) formData.set('overwrite', '1');

        fetch('save.php', {
            method: 'POST',
            body: formData
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (saveBtn) saveBtn.disabled = false;

            if (data.ok) {
                window.location.href = 'edit.php?saved=1';
            } else if (data.exists) {
                if (confirm('Version "' + data.label + '" already exists. Overwrite it?')) {
                    doSubmit(true);
                }
            } else {
                alert('Save failed: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(function(err) {
            if (saveBtn) saveBtn.disabled = false;
            alert('Save failed: ' + err.message);
        });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        doSubmit(false);
    });
}

function initCompetenceCells() {
    function applyLevel(select) {
        var cell = select.closest('.competence-edit-cell');
        if (!cell) return;
        cell.classList.remove('level-0', 'level-1', 'level-2', 'level-3');
        var val = parseInt(select.value, 10);
        if (val > 0) cell.classList.add('level-' + val);
    }

    document.querySelectorAll('.competence-edit-cell .level-select').forEach(function(sel) {
        applyLevel(sel);
        sel.addEventListener('change', function() { applyLevel(sel); });
    });
}

function initTabs() {    const buttons = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-panel');
    if (!buttons.length) return;

    var saved = localStorage.getItem('edit_active_tab');
    if (saved) {
        var found = false;
        buttons.forEach(function(btn) {
            if (btn.dataset.tab === saved) found = true;
        });
        if (found) {
            buttons.forEach(function(btn) { btn.classList.toggle('active', btn.dataset.tab === saved); });
            panels.forEach(function(p) { p.classList.toggle('active', p.dataset.tab === saved); });
        }
    }

    buttons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var tab = btn.dataset.tab;
            buttons.forEach(function(b) { b.classList.toggle('active', b.dataset.tab === tab); });
            panels.forEach(function(p) { p.classList.toggle('active', p.dataset.tab === tab); });
            localStorage.setItem('edit_active_tab', tab);

            var activePanel = document.querySelector('.tab-panel.active');
            if (activePanel) {
                activePanel.querySelectorAll('textarea.rich-field').forEach(function(ta) {
                    if (!ta.dataset.quillInit) initEditorOn(ta);
                });
                if (tab === 'competence') initCompetenceCells();
            }
        });
    });
}
