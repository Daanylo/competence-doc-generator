document.addEventListener('DOMContentLoaded', () => {
    initKpiButtons();
    initProfileVersionButton();
    initSaveNotification();
});

function initKpiButtons() {
    const container = document.getElementById('kpiContainer');
    const addBtn = document.getElementById('addKpi');
    if (!addBtn || !container) return;

    addBtn.addEventListener('click', () => {
        const entries = container.querySelectorAll('.kpi-entry');
        const idx = entries.length;
        const entry = createKpiEntry(idx);
        container.appendChild(entry);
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
            <textarea name="kpi[${idx}][kpi_description]" rows="3" placeholder="Describe the KPI..."></textarea>
        </div>
        <div class="form-group">
            <label>Proof / Assignments</label>
            <textarea name="kpi[${idx}][proof_text]" rows="3" placeholder="Describe proof..."></textarea>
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

function initProfileVersionButton() {
    const btn = document.getElementById('addProfileVersion');
    const container = document.getElementById('newProfileContainer');
    if (!btn || !container) return;

    btn.addEventListener('click', () => {
        if (container.querySelector('.new-profile-input')) return;

        const div = document.createElement('div');
        div.className = 'new-profile-input form-group';
        div.style.marginTop = '12px';
        div.innerHTML = `
            <label>New Profile Version Name</label>
            <input type="text" name="new_profile_version" placeholder="e.g. Intended Development V2 (Sprint 3)" autofocus>
        `;
        container.appendChild(div);
        div.querySelector('input').focus();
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
