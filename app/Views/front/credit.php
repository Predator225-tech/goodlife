<?= view('layout/header', ['title' => 'Créditation de compte']) ?>

<?php
$user = $user ?? [];
$solde = (float) ($user['solde'] ?? 0);
$isGold = (int) ($user['est_gold'] ?? 0) === 1;
?>

<div class="card">
    <h1>Créditation de votre compte</h1>
    <?= view('layout/flash') ?>

    <!-- Solde principal -->
    <div style="
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        color: white;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 20px;
        text-align: center;
        box-shadow: 0 8px 24px rgba(217, 119, 6, 0.3);
    ">
        <div style="font-size: 0.9em; opacity: 0.95; margin-bottom: 8px;">Solde actuel</div>
        <div style="font-size: 2.8em; font-weight: 700; font-family: 'Fraunces', serif;">
            <?= number_format($solde, 0, ',', ' ') ?>
        </div>
        <div style="font-size: 1.1em; opacity: 0.9;">Ar</div>
        <?php if ($isGold): ?>
            <div style="
                display: inline-block;
                background: rgba(255, 215, 0, 0.3);
                color: #FFD700;
                padding: 6px 12px;
                border-radius: 999px;
                font-size: 0.85em;
                font-weight: 600;
                margin-top: 12px;
                border: 1px solid rgba(255, 215, 0, 0.5);
            ">
                ⭐ Statut Gold Actif (-15%)
            </div>
        <?php endif; ?>
    </div>

    <!-- Informations utilisateur -->
    <div class="grid">
        <div class="kpi">
            <strong>Titulaire du compte</strong>
            <div><?= esc((string) ($user['nom'] ?? 'Utilisateur')) ?></div>
        </div>
        <div class="kpi">
            <strong>Email</strong>
            <div style="font-size: 0.9em;"><?= esc((string) ($user['email'] ?? '')) ?></div>
        </div>
    </div>

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #e5e7eb;">

    <h2>Recharger votre solde</h2>
    <p style="opacity: 0.8; margin: 8px 0 16px 0;">
        Entrez un code de recharge pour créditer votre compte. Les codes sont composés comme <code>WALLET-IMC-XXXX</code>.
    </p>

    <form id="creditForm">
        <div style="margin-bottom: 16px;">
            <label for="creditCode" style="display: block; margin-bottom: 8px; font-weight: 600;">Code de recharge</label>
            <input 
                type="text" 
                id="creditCode" 
                name="code" 
                placeholder="Ex: WALLET-IMC-0001"
                style="padding: 12px; font-size: 1em;"
                required
            >
        </div>

        <button type="submit" style="padding: 12px; font-size: 1.05em;">
            Valider le code
        </button>
    </form>

    <div id="creditMessage" style="
        margin-top: 16px;
        padding: 12px;
        border-radius: 12px;
        display: none;
    "></div>

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #e5e7eb;">

    <div style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-top: 20px;
    ">
        <a href="<?= site_url('/front/program') ?>" class="btn btn-secondary" style="text-decoration: none; text-align: center;">
            ← Retour au programme
        </a>
        <a href="<?= site_url('/front/account') ?>" class="btn btn-secondary" style="text-decoration: none; text-align: center;">
            Mon compte
        </a>
        <a href="<?= site_url('/auth/logout') ?>" class="btn" style="
            background: var(--danger);
            text-decoration: none;
            text-align: center;
        ">
            Déconnexion
        </a>
    </div>
</div>

<script>
    const creditForm = document.getElementById('creditForm');
    const creditMessage = document.getElementById('creditMessage');
    const soldeDisplay = document.querySelector('div[style*="background: linear-gradient"]');

    creditForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(creditForm);
        const payload = new URLSearchParams();
        payload.append('code', formData.get('code'));

        creditMessage.style.display = 'block';
        creditMessage.textContent = 'Validation en cours...';
        creditMessage.style.background = '#fef3c7';
        creditMessage.style.color = '#92400e';

        try {
            const response = await fetch('<?= site_url('/front/credit/recharge') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
                },
                body: payload.toString()
            });

            const data = await response.json();

            if (data.success) {
                creditMessage.textContent = `✓ ${data.message} | +${Number(data.montant).toLocaleString('fr-FR')} Ar crédités`;
                creditMessage.style.background = '#dcfce7';
                creditMessage.style.color = '#166534';

                // Mettre à jour l'affichage du solde
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                creditMessage.textContent = `✗ ${data.message || 'Erreur inconnue'}`;
                creditMessage.style.background = '#fee2e2';
                creditMessage.style.color = '#991b1b';
            }
        } catch (error) {
            creditMessage.textContent = '✗ Erreur de connexion';
            creditMessage.style.background = '#fee2e2';
            creditMessage.style.color = '#991b1b';
        }

        creditForm.reset();
    });
</script>

<?= view('layout/footer') ?>
