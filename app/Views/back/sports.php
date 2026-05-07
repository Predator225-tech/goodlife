<?= view('layout/header', ['title' => 'Admin sports']) ?>

<?php $sports = $sports ?? []; ?>

<div class="card">
    <h1>CRUD Sports</h1>
    <?= view('layout/flash') ?>

    <form action="<?= site_url('/back/sports/create') ?>" method="post">
        <div class="grid">
            <div><label>Nom</label><input name="nom" required></div>
            <div><label>Indice calories</label><input type="number" name="calories_burn_index" required></div>
            <div style="display:flex; align-items:flex-end;"><button type="submit">Ajouter</button></div>
        </div>
    </form>

    <table style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Indice</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sports as $sport): ?>
                <tr>
                    <td><?= esc((string) ($sport['nom'] ?? '')) ?></td>
                    <td><?= esc((string) ($sport['calories_burn_index'] ?? '')) ?></td>
                    <td>
                        <form action="<?= site_url('/back/sports/delete/' . $sport['id']) ?>" method="post">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= view('layout/footer') ?>
