// ────────────────────────────────────────
// Interactions de l’interface — Gabin
// ────────────────────────────────────────

// Gère les interactions côté navigateur : menu, confirmations, durée prévisualisée et retours pendant les soumissions.

function togglePersonnelCategorie(categorie) {
    const blocPnt = document.getElementById('bloc-pnt');
    const blocPnc = document.getElementById('bloc-pnc');
    if (!blocPnt || !blocPnc) return;

    if (categorie === 'PNT') {
        blocPnt.style.display = 'block';
        blocPnc.style.display = 'none';
    } else {
        blocPnt.style.display = 'none';
        blocPnc.style.display = 'block';
    }
}

// ─── Gabin — Navigation mobile ───
// Cette classe active le repli mobile uniquement si JavaScript est disponible.
// Sans script, les liens du menu restent visibles et utilisables.
document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const menu = document.querySelector('.menu-toggle');
    menu?.addEventListener('click', () => {
        // aria-expanded décrit l'état réel du menu aux lecteurs d'écran.
        const open = sidebar.classList.toggle('open');
        menu.setAttribute('aria-expanded', String(open));
    });
    // Échap ferme le menu mobile et restitue le focus au bouton qui l'a ouvert.
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && window.matchMedia('(max-width: 820px)').matches && sidebar?.classList.contains('open')) {
            sidebar.classList.remove('open');
            menu.setAttribute('aria-expanded', 'false');
            menu.focus();
        }
    });
    // L'état actif est calculé côté PHP ; cette attribution couvre aussi les anciennes vues.
    document.querySelectorAll('.sidebar-nav a.active').forEach(a => a.setAttribute('aria-current', 'page'));

    // ─── Gabin — Confirmation des suppressions ───
    document.querySelectorAll('form.inline-form').forEach(form => {
        if (/action=(supprimer|supprimerRetard|retirer)(?:&|$)/.test(form.action)) {
            form.addEventListener('submit', event => {
                const row = form.closest('tr');
                const item = row ? [...row.cells].slice(0, 3).map(cell => cell.textContent.trim().replace(/\s+/g, ' ')).join(' — ').slice(0, 140) : 'cet élément';
                if (!confirm(`Confirmer la suppression de ${item} ?`)) event.preventDefault();
            });
        }
    });

    // ─── Gabin — Durée du vol ───
    const depart = document.getElementById('dateHeuredepart');
    const arrivee = document.getElementById('dateheurearrivee');
    const duree = document.getElementById('dureevol');
    const updateDuree = () => {
        if (!depart || !arrivee || !duree) return;
        const minutes = (new Date(arrivee.value) - new Date(depart.value)) / 60000;
        duree.value = Number.isFinite(minutes) && minutes > 0 ? Math.round(minutes) : '';
        arrivee.setCustomValidity(arrivee.value && !(minutes > 0) ? 'L’arrivée doit être postérieure au départ.' : '');
    };
    depart?.addEventListener('input', updateDuree);
    arrivee?.addEventListener('input', updateDuree);
    updateDuree();

    // ─── Gabin — Présentation des tableaux ───
    // Les listes vides gardent un état lisible sur tous les parcours.
    document.querySelectorAll('table').forEach(table => {
        if (table.tBodies[0] && !table.tBodies[0].rows.length) {
            const cell = table.tBodies[0].insertRow().insertCell();
            cell.colSpan = table.tHead?.rows[0]?.cells.length || 1;
            cell.className = 'table-empty';
            cell.textContent = 'Aucun élément à afficher.';
        }
        // Alignement numérique des colonnes de quantités et identifiants.
        const heads = [...(table.tHead?.rows[0]?.cells || [])];
        heads.forEach((head, index) => {
            if (/^(ID|Capacité|Sièges|Nombre|Passagers|Distance|Durée|Heures|Effectif)/i.test(head.textContent.trim())) {
                head.classList.add('numeric');
                [...(table.tBodies[0]?.rows || [])].forEach(row => row.cells[index]?.classList.add('numeric'));
            }
        });
    });

    // ─── Gabin — Envoi des formulaires ───
    document.querySelectorAll('form[method="POST"]:not(.inline-form)').forEach(form => {
        let submitting = false;
        form.addEventListener('submit', event => {
            if (event.defaultPrevented) return;
            if (submitting) { event.preventDefault(); return; }
            submitting = true;
            form.setAttribute('aria-busy', 'true');
            form.querySelectorAll('button[type="submit"]').forEach(button => {
                button.dataset.originalLabel = button.textContent;
                button.disabled = true;
                button.textContent = form.action.includes('action=verifier') ? 'Connexion…' : 'Enregistrement…';
            });
        });
        window.addEventListener('pageshow', () => {
            submitting = false;
            form.removeAttribute('aria-busy');
            form.querySelectorAll('button[data-original-label]').forEach(button => {
                button.disabled = false;
                button.textContent = button.dataset.originalLabel;
            });
        });
    });
});
