<?php
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$basePath = rtrim(str_replace('/public', '', $scriptDir), '/');
if ($basePath === '') {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Wallet</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary:   #1a73e8;
            --success:   #1e8f4e;
            --danger:    #d32f2f;
            --warning:   #f57c00;
            --bg:        #f4f6fb;
            --card:      #ffffff;
            --border:    #dde3ed;
            --text:      #202124;
            --muted:     #5f6368;
            --radius:    10px;
            --shadow:    0 2px 12px rgba(0,0,0,.08);
        }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        header { background: var(--primary); color: #fff; padding: 18px 32px; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
        header h1 { font-size: 1.5rem; font-weight: 700; }
        main { max-width: 1100px; margin: 32px auto; padding: 0 20px; display: grid; gap: 28px; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        .card-header { background: var(--primary); color: #fff; padding: 14px 24px; font-size: 1.05rem; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .card-body { padding: 24px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        label { font-size: .875rem; font-weight: 600; color: var(--muted); }
        input[type="text"], input[type="number"], input[type="tel"] { padding: 10px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-size: .95rem; transition: border-color .2s; outline: none; }
        input:focus { border-color: var(--primary); }
        .tabs { display: flex; border-bottom: 2px solid var(--border); margin-bottom: 20px; }
        .tab-btn { padding: 10px 24px; background: none; border: none; cursor: pointer; font-size: .95rem; font-weight: 600; color: var(--muted); border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all .2s; }
        .tab-btn.active { color: var(--primary); border-bottom-color: var(--primary); }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
        .btn { padding: 11px 28px; border: none; border-radius: 8px; font-size: .95rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: opacity .2s, transform .1s; }
        .btn:active { transform: scale(.97); }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-warning { background: var(--warning); color: #fff; }
        .btn:hover { opacity: .88; }
        .btn-row { margin-top: 20px; display: flex; gap: 12px; flex-wrap: wrap; }
        .alert { padding: 12px 18px; border-radius: 8px; font-size: .9rem; margin-top: 16px; display: none; }
        .alert.show { display: block; }
        .alert-success { background: #e6f4ea; color: #1e8f4e; border: 1px solid #b7dfbf; }
        .alert-error { background: #fce8e6; color: #c62828; border: 1px solid #f5c6c6; }
        .alert ul { padding-left: 18px; margin-top: 4px; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .9rem; }
        thead tr { background: var(--primary); color: #fff; }
        th, td { padding: 12px 16px; text-align: left; }
        tbody tr:nth-child(even) { background: #f8f9fc; }
        tbody tr:hover { background: #eaf2ff; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .78rem; font-weight: 700; }
        .badge-depot { background: #e6f4ea; color: #1e8f4e; }
        .badge-retrait { background: #fce8e6; color: #c62828; }
        .spinner { width: 18px; height: 18px; border: 3px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; display: none; }
        .loading .spinner { display: inline-block; }
        .loading .btn-label { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .empty-state { text-align: center; padding: 40px; color: var(--muted); }
        #frais-info { background: #fff3e0; color: #e65100; border: 1px solid #ffcc80; padding: 10px 14px; border-radius: 8px; font-size: .88rem; margin-bottom: 12px; display: none; }
    </style>
</head>
<body>

<header>
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 12h2"/><path d="M2 10h20"/>
    </svg>
    <h1>Gestion de Wallet</h1>
</header>

<main>

    <!-- PARTIE 1 : Créer un Wallet -->
    <section class="card">
        <div class="card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
            Partie 1 — Créer un Wallet
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group"><label>Nom *</label><input type="text" id="c_nom" placeholder="Ex : Diallo"></div>
                <div class="form-group"><label>Prénom *</label><input type="text" id="c_prenom" placeholder="Ex : Moussa"></div>
                <div class="form-group"><label>Téléphone *</label><input type="tel" id="c_telephone" placeholder="Ex : 770000000"></div>
                <div class="form-group"><label>Code Wallet *</label><input type="text" id="c_code" placeholder="Ex : WLT-001"></div>
                <div class="form-group"><label>Solde initial (CFA)</label><input type="number" id="c_solde" placeholder="0" min="0" value="0"></div>
            </div>
            <div class="btn-row">
                <button class="btn btn-primary" id="btnCreer" onclick="creerWallet()">
                    <span class="spinner"></span><span class="btn-label">Créer le Wallet</span>
                </button>
            </div>
            <div class="alert" id="alertCreer"></div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="card-body">
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('depot', this)">💰 Dépôt</button>
                <button class="tab-btn"        onclick="switchTab('retrait', this)">💸 Retrait</button>
            </div>

            <div class="tab-panel active" id="tab-depot">
                <div class="form-grid">
                    <div class="form-group"><label>Téléphone du Wallet *</label><input type="tel" id="d_telephone" placeholder="Ex : 770000000"></div>
                    <div class="form-group"><label>Montant à déposer (CFA) *</label><input type="number" id="d_montant" placeholder="Ex : 5000" min="1"></div>
                </div>
                <div class="btn-row">
                    <button class="btn btn-success" id="btnDepot" onclick="faireDepot()">
                        <span class="spinner"></span><span class="btn-label">Effectuer le Dépôt</span>
                    </button>
                </div>
                <div class="alert" id="alertDepot"></div>
            </div>

            <div class="tab-panel" id="tab-retrait">
                <div class="form-grid">
                    <div class="form-group"><label>Téléphone du Wallet *</label><input type="tel" id="r_telephone" placeholder="Ex : 770000000"></div>
                    <div class="form-group"><label>Montant à retirer (CFA) *</label><input type="number" id="r_montant" placeholder="Ex : 2000" min="1" oninput="afficherFrais(this.value)"></div>
                </div>
                <div id="frais-info"></div>
                <div class="btn-row">
                    <button class="btn btn-warning" id="btnRetrait" onclick="faireRetrait()">
                        <span class="spinner"></span><span class="btn-label">Effectuer le Retrait</span>
                    </button>
                </div>
                <div class="alert" id="alertRetrait"></div>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
            Partie 3 — Historique des Transactions
            <button onclick="rafraichirTransactions()" class="btn" style="margin-left:auto;background:rgba(255,255,255,.2);color:#fff;padding:6px 14px;font-size:.82rem;">↻ Actualiser</button>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th><th>Code Transaction</th><th>Titulaire</th>
                            <th>Téléphone</th><th>Type</th><th>Montant (CFA)</th>
                            <th>Frais (CFA)</th><th>Date / Heure</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyTransactions">
                        <?php if (empty($transactions)): ?>
                        <tr><td colspan="8"><div class="empty-state">Aucune transaction pour le moment.</div></td></tr>
                        <?php else: ?>
                        <?php foreach ($transactions as $i => $t): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><code><?= htmlspecialchars($t['code']) ?></code></td>
                            <td><?= htmlspecialchars($t['prenom'] . ' ' . $t['nom']) ?></td>
                            <td><?= htmlspecialchars($t['telephone']) ?></td>
                            <td><span class="badge <?= $t['type'] === 'Dépôt' ? 'badge-depot' : 'badge-retrait' ?>"><?= htmlspecialchars($t['type']) ?></span></td>
                            <td><?= number_format((float)$t['montant'], 2, ',', ' ') ?></td>
                            <td><?= number_format((float)$t['frais'], 2, ',', ' ') ?></td>
                            <td><?= htmlspecialchars($t['date_heure']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</main>

<script>
const BASE = '<?= $basePath ?>';

function url(path) {
    return BASE + path;
}

function switchTab(name, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

function showAlert(id, message, type) {
    const el = document.getElementById(id);
    el.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error') + ' show';
    if (Array.isArray(message)) {
        el.innerHTML = '<ul>' + message.map(m => `<li>${esc(m)}</li>`).join('') + '</ul>';
    } else {
        el.textContent = message;
    }
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
function hideAlert(id) {
    const el = document.getElementById(id);
    el.className = 'alert';
    el.textContent = '';
}

function setLoading(btnId, state) {
    const btn = document.getElementById(btnId);
    btn.classList.toggle('loading', state);
    btn.disabled = state;
}

async function postData(path, params) {
    const body = new URLSearchParams(params);
    const resp = await fetch(url(path), {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString()
    });
    if (!resp.ok) throw new Error('HTTP ' + resp.status);
    return resp.json();
}

async function creerWallet() {
    hideAlert('alertCreer');
    const nom       = document.getElementById('c_nom').value.trim();
    const prenom    = document.getElementById('c_prenom').value.trim();
    const telephone = document.getElementById('c_telephone').value.trim();
    const code      = document.getElementById('c_code').value.trim();
    const solde     = document.getElementById('c_solde').value;

    setLoading('btnCreer', true);
    try {
        const data = await postData('/wallet/creer', { nom, prenom, telephone, code, solde });
        if (data.success) {
            showAlert('alertCreer', data.message, 'success');
            ['c_nom','c_prenom','c_telephone','c_code'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('c_solde').value = '0';
            rafraichirTransactions();
        } else {
            showAlert('alertCreer', data.errors, 'error');
        }
    } catch(e) {
        showAlert('alertCreer', 'Erreur : ' + e.message + '. Vérifiez que le serveur tourne et que le .htaccess est actif.', 'error');
    } finally {
        setLoading('btnCreer', false);
    }
}

async function faireDepot() {
    hideAlert('alertDepot');
    const telephone = document.getElementById('d_telephone').value.trim();
    const montant   = document.getElementById('d_montant').value;

    setLoading('btnDepot', true);
    try {
        const data = await postData('/wallet/depot', { telephone, montant });
        if (data.success) {
            showAlert('alertDepot', data.message + ' | Nouveau solde : ' + fmt(data.nouveau_solde) + ' CFA', 'success');
            document.getElementById('d_telephone').value = '';
            document.getElementById('d_montant').value = '';
            rafraichirTransactions();
        } else {
            showAlert('alertDepot', data.errors, 'error');
        }
    } catch(e) {
        showAlert('alertDepot', 'Erreur : ' + e.message, 'error');
    } finally {
        setLoading('btnDepot', false);
    }
}

function afficherFrais(val) {
    const m = parseFloat(val);
    const fi = document.getElementById('frais-info');
    if (m > 0) {
        const frais = Math.min(m * 0.01, 5000);
        fi.style.display = 'block';
        fi.textContent = '⚠️ Frais estimés : ' + fmt(frais) + ' CFA (1%, plafonné à 5 000 CFA) — Total débité : ' + fmt(m + frais) + ' CFA';
    } else {
        fi.style.display = 'none';
    }
}

async function faireRetrait() {
    hideAlert('alertRetrait');
    const telephone = document.getElementById('r_telephone').value.trim();
    const montant   = document.getElementById('r_montant').value;

    setLoading('btnRetrait', true);
    try {
        const data = await postData('/wallet/retrait', { telephone, montant });
        if (data.success) {
            showAlert('alertRetrait', data.message + ' | Nouveau solde : ' + fmt(data.nouveau_solde) + ' CFA', 'success');
            document.getElementById('r_telephone').value = '';
            document.getElementById('r_montant').value = '';
            document.getElementById('frais-info').style.display = 'none';
            rafraichirTransactions();
        } else {
            showAlert('alertRetrait', data.errors, 'error');
        }
    } catch(e) {
        showAlert('alertRetrait', 'Erreur : ' + e.message, 'error');
    } finally {
        setLoading('btnRetrait', false);
    }
}

async function rafraichirTransactions() {
    try {
        const data = await fetch(url('/transactions')).then(r => r.json());
        const tbody = document.getElementById('tbodyTransactions');
        if (!data.success || !data.data.length) {
            tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state">Aucune transaction pour le moment.</div></td></tr>';
            return;
        }
        tbody.innerHTML = data.data.map((t, i) => `
            <tr>
                <td>${i+1}</td>
                <td><code>${esc(t.code)}</code></td>
                <td>${esc(t.prenom + ' ' + t.nom)}</td>
                <td>${esc(t.telephone)}</td>
                <td><span class="badge ${t.type === 'Dépôt' ? 'badge-depot' : 'badge-retrait'}">${esc(t.type)}</span></td>
                <td>${fmt(t.montant)}</td>
                <td>${fmt(t.frais)}</td>
                <td>${esc(t.date_heure)}</td>
            </tr>`).join('');
    } catch(e) {
        console.error('Erreur rafraîchissement transactions :', e);
    }
}

function esc(str) { const d = document.createElement('div'); d.textContent = String(str); return d.innerHTML; }
function fmt(n)   { return parseFloat(n).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
</script>
</body>
</html>
