(function () {
    var modal = document.getElementById('apercu-modal');
    if (!modal) return;

    var overlay = modal.querySelector('.apercu-modal__overlay');
    var closeBtn = modal.querySelector('.apercu-modal__close');
    var titleEl = modal.querySelector('.apercu-modal__title');
    var metaEl = modal.querySelector('.apercu-modal__meta');
    var bodyEl = modal.querySelector('.apercu-modal__body');
    var loadingEl = modal.querySelector('.apercu-modal__loading');

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function badgeEtat(etat) {
        var e = escapeHtml(etat || 'en attente');
        var cls = 'etat-badge etat-badge--' + String(etat || 'en attente').toLowerCase().replace(/\s+/g, '-');
        return '<span class="' + cls + '">' + e + '</span>';
    }

    function renderCours(cours, type) {
        if (!cours || !cours.length) {
            return '<p class="apercu-empty">Aucun cours à venir.</p>';
        }
        var tiersLabel = type === 'moniteur' ? 'Candidat' : 'Moniteur';
        var rows = cours.map(function (c) {
            var tiers = type === 'moniteur'
                ? escapeHtml((c.prenom_candidat || '') + ' ' + (c.nom_candidat || ''))
                : escapeHtml((c.prenom_moniteur || '') + ' ' + (c.nom_moniteur || ''));
            return '<tr>' +
                '<td><strong>' + escapeHtml(c.titre || '—') + '</strong></td>' +
                '<td>' + escapeHtml(c.type_de_lecon || '—') + '</td>' +
                '<td>' + tiers + '</td>' +
                '<td>' + escapeHtml(c.dateheuredebut || '') + '</td>' +
                '<td>' + escapeHtml(c.dateheuref || '—') + '</td>' +
                '<td>' + badgeEtat(c.etat) + '</td>' +
                '</tr>';
        }).join('');
        return '<table class="apercu-table"><thead><tr>' +
            '<th>Leçon</th><th>Type</th><th>' + tiersLabel + '</th><th>Début</th><th>Fin</th><th>État</th>' +
            '</tr></thead><tbody>' + rows + '</tbody></table>';
    }

    function renderExamens(examens, type) {
        if (!examens || !examens.length) {
            return '<p class="apercu-empty">Aucun examen à venir.</p>';
        }
        var rows = examens.map(function (ex) {
            var candidat = type === 'moniteur'
                ? '<td>' + escapeHtml((ex.prenom_candidat || '') + ' ' + (ex.candidat_nom || '')) + '</td>'
                : '';
            return '<tr>' +
                (type === 'moniteur' ? candidat : '') +
                '<td>' + escapeHtml(ex.date_examen || ex.date_et_heure_examen || '') + '</td>' +
                '<td>' + escapeHtml(ex.type_de_permis || '—') + '</td>' +
                '<td>' + escapeHtml(ex.vehicule || '—') + '</td>' +
                '</tr>';
        }).join('');
        var head = type === 'moniteur'
            ? '<th>Candidat</th><th>Date</th><th>Permis</th><th>Véhicule</th>'
            : '<th>Date</th><th>Permis</th><th>Véhicule</th>';
        return '<table class="apercu-table"><thead><tr>' + head + '</tr></thead><tbody>' + rows + '</tbody></table>';
    }

    function renderContent(data) {
        var p = data.personne || {};
        var nom = escapeHtml((p.prenom || '') + ' ' + (p.nom || ''));
        var typeLabel = data.type === 'moniteur' ? 'Moniteur' : 'Candidat';
        titleEl.textContent = nom.trim() || 'Aperçu';
        metaEl.textContent = typeLabel + (p.email ? ' · ' + p.email : '');

        var nbCours = (data.cours || []).length;
        var nbExamens = (data.examens || []).length;

        bodyEl.innerHTML =
            '<div class="apercu-section">' +
            '<h4>Prochains cours <span class="apercu-badge">' + nbCours + '</span></h4>' +
            renderCours(data.cours, data.type) +
            '</div>' +
            '<div class="apercu-section">' +
            '<h4>Prochains examens <span class="apercu-badge">' + nbExamens + '</span></h4>' +
            renderExamens(data.examens, data.type) +
            '</div>';
    }

    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        bodyEl.innerHTML = '';
    }

    function showLoading() {
        loadingEl.hidden = false;
        bodyEl.innerHTML = '';
    }

    function hideLoading() {
        loadingEl.hidden = true;
    }

    window.openApercuModal = function (type, id) {
        openModal();
        showLoading();
        fetch('index.php?ajax=apercu&type=' + encodeURIComponent(type) + '&id=' + encodeURIComponent(id))
            .then(function (r) {
                if (!r.ok) throw new Error('Erreur chargement');
                return r.json();
            })
            .then(function (data) {
                hideLoading();
                if (data.error) {
                    bodyEl.innerHTML = '<p class="apercu-empty">' + escapeHtml(data.error) + '</p>';
                    return;
                }
                renderContent(data);
            })
            .catch(function () {
                hideLoading();
                bodyEl.innerHTML = '<p class="apercu-empty">Impossible de charger les informations.</p>';
            });
    };

    overlay.addEventListener('click', closeModal);
    closeBtn.addEventListener('click', closeModal);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    document.querySelectorAll('.table-row-clickable[data-apercu-type]').forEach(function (row) {
        row.addEventListener('click', function () {
            openApercuModal(row.getAttribute('data-apercu-type'), row.getAttribute('data-apercu-id'));
        });
        row.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openApercuModal(row.getAttribute('data-apercu-type'), row.getAttribute('data-apercu-id'));
            }
        });
    });

    document.querySelectorAll('.link-voir-apercu').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            openApercuModal(link.getAttribute('data-apercu-type'), link.getAttribute('data-apercu-id'));
        });
    });
})();
