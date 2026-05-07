<?= view('layout/header', ['title' => 'Mon compte']) ?>

<div class="container">
    <div class="card">
        <h1>Mon Compte</h1>
        <div style="display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;">
            <a href="<?= site_url('/front/program') ?>" class="btn">Programme</a>
            <a href="<?= site_url('/auth/logout') ?>" class="btn" style="background: #b91c1c;">Deconnexion</a>
        </div>

        <?= view('layout/flash') ?>

        <div class="grid">
            <div class="kpi">
                <strong>Statut</strong>
                <div><?= (int) $user['est_gold'] === 1 ? '⭐ Gold' : 'Standard' ?></div>
            </div>
            <div class="kpi">
                <strong>Solde wallet</strong>
                <div style="font-size: 1.4em; color: #d97706;"><?= number_format((float) $user['solde'], 0, ',', ' ') ?> Ar</div>
            </div>
            <div class="kpi">
                <strong>IMC initial</strong>
                <div><?= (float) ($profil['imc_initial'] ?? 0) ?></div>
            </div>
            <div class="kpi">
                <strong>Genre</strong>
                <div><?= $user['genre'] === 'M' ? 'Masculin' : 'Feminin' ?></div>
            </div>
        </div>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #e5e7eb;">

        <h2>Informations Personnelles</h2>
        <form action="<?= site_url('/front/account/update-nom') ?>" method="post">
            <div class="grid">
                <div>
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= esc($user['nom']) ?>" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= esc($user['email']) ?>" disabled>
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button type="submit">Mettre a jour</button>
                </div>
            </div>
        </form>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #e5e7eb;">

        <h2>Profil de Sante</h2>
        <?php if ($profil): ?>
            <div class="grid">
                <div class="kpi">
                    <strong>Taille</strong>
                    <div><?= (float) $profil['taille'] ?> cm</div>
                </div>
                <div class="kpi">
                    <strong>Poids</strong>
                    <div><?= (float) $profil['poids'] ?> kg</div>
                </div>
                <div class="kpi">
                    <strong>IMC</strong>
                    <div><?= (float) $profil['imc_initial'] ?></div>
                </div>
                <div class="kpi">
                    <strong>Objectif</strong>
                    <div><?php
                        $objectif = match ((int) $profil['id_objectif']) {
                            1 => 'Prise de poids',
                            2 => 'Perte de poids',
                            3 => 'IMC ideal',
                            default => 'Inconnu',
                        };
                        echo $objectif;
                    ?></div>
                </div>
            </div>
        <?php else: ?>
            <p class="muted">Profil non encore complete. <a href="<?= site_url('/front/health') ?>">Completer votre profil</a></p>
        <?php endif; ?>
    </div>
</div>

<?= view('layout/footer') ?>
