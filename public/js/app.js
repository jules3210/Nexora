function attacherCheckboxes() {
    document.querySelectorAll('.tache-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            const id = this.dataset.id;
            fetch('/tache/toggle/' + id, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(response => response.json())
                .then(data => {
                    this.checked = data.estFaite;
                });
        });
    });
}

function chargerTaches(date) {
    fetch('/taches/jour?date=' + date)
        .then(response => response.text())
        .then(html => {
            document.getElementById('taches-container').innerHTML = html;
            // Mettre à jour les boutons de navigation
            const prevDate = new Date(date);
            prevDate.setDate(prevDate.getDate() - 1);
            const nextDate = new Date(date);
            nextDate.setDate(nextDate.getDate() + 1);

            document.getElementById('btn-prev').dataset.date = prevDate.toISOString().split('T')[0];
            document.getElementById('btn-next').dataset.date = nextDate.toISOString().split('T')[0];
            document.getElementById('date-label').textContent = new Date(date).toLocaleDateString('fr-FR');

            attacherCheckboxes();
        });
}

// Initialisation au chargement de la page
attacherCheckboxes();

document.getElementById('btn-prev').addEventListener('click', function () {
    chargerTaches(this.dataset.date);
});

document.getElementById('btn-next').addEventListener('click', function () {
    chargerTaches(this.dataset.date);
});


function toggleDropdown() {
    const panel = document.getElementById('entreprisePanel');
    const btn   = document.getElementById('entrepriseBtn');
    const isOpen = panel.classList.contains('open');
    panel.classList.toggle('open', !isOpen);
    btn.classList.toggle('active', !isOpen);
    if (!isOpen) {
        document.getElementById('entrepriseSearch').focus();
    }
}

function selectEntreprise(value) {
    document.getElementById('entrepriseHidden').value = value;
    const btn = document.getElementById('entrepriseBtn');
    btn.innerHTML = value
    ? value + ' <span class="arrow">▼</span>'
    : 'Entreprise <span class="arrow">▼</span>';
    btn.classList.toggle('active', value !== '');
    document.getElementById('entreprisePanel').classList.remove('open');
    document.getElementById('filterForm').submit();
}

function filterEntreprises(query) {
    const items = document.querySelectorAll('#entrepriseList .dropdown-item[data-name]');
    const q = query.toLowerCase();
    let found = 0;
    items.forEach(item => {
        const match = item.dataset.name.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) found++;
    });
    let emptyMsg = document.getElementById('dropdownEmpty');
    if (!emptyMsg) {
        emptyMsg = document.createElement('div');
        emptyMsg.id = 'dropdownEmpty';
        emptyMsg.className = 'dropdown-empty';
        emptyMsg.textContent = 'Aucune entreprise trouvée';
        document.getElementById('entrepriseList').appendChild(emptyMsg);
    }
    emptyMsg.style.display = found === 0 ? '' : 'none';
}

document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('entrepriseDropdown');
    if (!wrapper.contains(e.target)) {
        document.getElementById('entreprisePanel').classList.remove('open');
        document.getElementById('entrepriseBtn').classList.remove('active');
    }
});