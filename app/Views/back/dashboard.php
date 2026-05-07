<?= view('layout/header', ['title' => 'Dashboard admin']) ?>

<?php $stats = $stats ?? []; ?>

<div class="card">
    <h1>Dashboard Admin</h1>
    <p class="muted">Vue globale des statistiques metier.</p>

    <div class="grid">
        <div class="kpi"><strong>Utilisateurs</strong><div><?= esc((string) ($stats['users_total'] ?? 0)) ?></div></div>
        <div class="kpi"><strong>Gold</strong><div><?= esc((string) ($stats['users_gold'] ?? 0)) ?></div></div>
        <div class="kpi"><strong>Regimes</strong><div><?= esc((string) ($stats['regimes_total'] ?? 0)) ?></div></div>
        <div class="kpi"><strong>Sports</strong><div><?= esc((string) ($stats['sports_total'] ?? 0)) ?></div></div>
        <div class="kpi"><strong>Codes wallet utilises</strong><div><?= esc((string) ($stats['wallet_used'] ?? 0)) ?></div></div>
        <div class="kpi"><strong>CA achats</strong><div><?= esc(number_format((float) ($stats['total_achats'] ?? 0), 2, ',', ' ')) ?> Ar</div></div>
    </div>

    <div style="margin-top: 18px;" class="grid">
        <a class="btn" href="<?= site_url('/back/regimes') ?>">Gerer les regimes</a>
        <a class="btn btn-secondary" href="<?= site_url('/back/sports') ?>">Gerer les sports</a>
    </div>
</div>

<?= view('layout/footer') ?>
