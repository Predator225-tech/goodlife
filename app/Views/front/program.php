<?= view('layout/header', ['title' => 'Programme']) ?>

<?php
$user = $user ?? [];
$profil = $profil ?? [];
$regime = $regime ?? [];
$sport = $sport ?? [];
$tarif = $tarif ?? [];
$dureeJours = $dureeJours ?? 0;
?>

<div class="card">
    <h1>Votre programme personnalise</h1>
    <?= view('layout/flash') ?>

    <div class="grid">
        <div class="kpi">
            <strong>Client</strong>
            <div><?= esc((string) ($user['nom'] ?? '')) ?></div>
        </div>
        <div class="kpi">
            <strong>Solde wallet</strong>
            <div id="walletBalance\"><?= esc(number_format((float) ($user['solde'] ?? 0), 2, ',', ' ')) ?> Ar</div>
        </div>
        <div class="kpi">
            <strong>Statut Gold</strong>
            <div><?= (int) ($user['est_gold'] ?? 0) === 1 ? 'Actif' : 'Inactif' ?></div>
        </div>
        <div class="kpi">
            <strong>IMC initial</strong>
            <div><?= esc((string) ($profil['imc_initial'] ?? '')) ?></div>
        </div>
    </div>

    <hr style="margin: 18px 0; border: 0; border-top: 1px solid #e5e7eb;">

    <h2>Suggestion automatique</h2>
    <div class="grid">
        <div>
            <p><strong>Regime:</strong> <?= esc((string) ($regime['nom'] ?? 'Aucune suggestion')) ?></p>
            <p><strong>Duree estimee:</strong> <?= esc((string) $dureeJours) ?> jours</p>
            <p><strong>Prix:</strong> <?= esc(number_format((float) ($tarif['prix_total'] ?? 0), 2, ',', ' ')) ?> Ar</p>
            <p><strong>Remise Gold:</strong> -15%</p>
        </div>
        <div>
            <p><strong>Sport conseille:</strong> <?= esc((string) ($sport['nom'] ?? 'Aucune suggestion')) ?></p>
            <p><strong>Indice calories:</strong> <?= esc((string) ($sport['calories_burn_index'] ?? '-')) ?></p>
        </div>
    </div>

    <div class="grid" style="margin-top: 16px;">
        <form action="<?= site_url('/front/program/gold') ?>" method="post">
            <button type="submit">Activer Gold (20 000 Ar)</button>
        </form>
        <a class="btn btn-secondary" href="<?= site_url('/front/program/pdf-advanced') ?>">Exporter en PDF</a>
    </div>

    <hr style="margin: 18px 0; border: 0; border-top: 1px solid #e5e7eb;">

    <h2>Recharger le wallet</h2>
    <form id="walletForm">
        <div class="grid">
            <div>
                <label for="walletCode">Code wallet</label>
                <input type="text" id="walletCode" name="code" placeholder="WALLET-IMC-0001" required>
            </div>
            <div style="display:flex; align-items:flex-end;">
                <button type="submit">Valider le code</button>
            </div>
        </div>
    </form>
    <p id="walletMessage" class="muted"></p>
</div>

<script>
    const walletForm = document.getElementById('walletForm');
    const walletMessage = document.getElementById('walletMessage');
    const walletBalance = document.getElementById('walletBalance');

    walletForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(walletForm);
        const payload = new URLSearchParams();
        payload.append('code', formData.get('code'));

        const response = await fetch('<?= site_url('/front/wallet/recharge') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
            },
            body: payload.toString()
        });

        const data = await response.json();

        if (data.success) {
            walletMessage.textContent = `${data.message} (+${data.montant} Ar)`;
            walletBalance.textContent = `${Number(data.solde).toLocaleString('fr-FR')} Ar`;
            walletMessage.style.color = '#166534';
        } else {
            walletMessage.textContent = data.message;
            walletMessage.style.color = '#991b1b';
        }
    });
</script>

<?= view('layout/footer') ?>
