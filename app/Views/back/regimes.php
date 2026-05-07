<?= view('layout/header', ['title' => 'Admin regimes']) ?>

<?php $regimes = $regimes ?? []; ?>

<div class="card">
    <h1>CRUD Regimes</h1>
    <?= view('layout/flash') ?>

    <form action="<?= site_url('/back/regimes/create') ?>" method="post">
        <div class="grid">
            <div><label>Nom</label><input name="nom" required></div>
            <div><label>% Viande</label><input type="number" step="0.01" name="p_viande" required></div>
            <div><label>% Poisson</label><input type="number" step="0.01" name="p_poisson" required></div>
            <div><label>% Volaille</label><input type="number" step="0.01" name="p_volaille" required></div>
            <div><label>Impact poids/semaine</label><input type="number" step="0.01" name="impact_poids_par_semaine" required></div>
            <div style="display:flex; align-items:flex-end;"><button type="submit">Ajouter</button></div>
        </div>
    </form>

    <table style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>% Viande</th>
                <th>% Poisson</th>
                <th>% Volaille</th>
                <th>Impact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($regimes as $regime): ?>
                <tr>
                    <td><?= esc((string) ($regime['nom'] ?? '')) ?></td>
                    <td><?= esc((string) ($regime['p_viande'] ?? '')) ?></td>
                    <td><?= esc((string) ($regime['p_poisson'] ?? '')) ?></td>
                    <td><?= esc((string) ($regime['p_volaille'] ?? '')) ?></td>
                    <td><?= esc((string) ($regime['impact_poids_par_semaine'] ?? '')) ?></td>
                    <td>
                        <form action="<?= site_url('/back/regimes/delete/' . $regime['id']) ?>" method="post">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= view('layout/footer') ?>
