<?= view('layout/header', ['title' => 'Admin wallet']) ?>

<?php $codes = $codes ?? []; ?>

<div class="card">
    <h1>Gestion des codes wallet</h1>
    <?= view('layout/flash') ?>

    <form action="<?= site_url('/back/wallet/create') ?>" method="post">
        <div class="grid">
            <div><label>Code</label><input name="code" required></div>
            <div><label>Montant</label><input type="number" step="0.01" name="montant" required></div>
            <div style="display:flex; align-items:flex-end;"><button type="submit">Ajouter</button></div>
        </div>
    </form>

    <table style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Code</th>
                <th>Montant</th>
                <th>Valide</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($codes as $code): ?>
                <tr>
                    <td><?= esc((string) ($code['code'] ?? '')) ?></td>
                    <td><?= esc((string) ($code['montant'] ?? '')) ?></td>
                    <td><?= (int) ($code['est_valide'] ?? 0) === 1 ? 'Oui' : 'Non' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= view('layout/footer') ?>
