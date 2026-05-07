<?= view('layout/header', ['title' => 'Inscription']) ?>

<div class="card">
    <h1>Inscription - Etape 1</h1>
    <p class="muted">Renseignez vos informations personnelles pour commencer.</p>

    <?= view('layout/flash') ?>

    <form action="<?= site_url('/auth/register') ?>" method="post">
        <div class="grid">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= old('nom') ?>" required>
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
            </div>

            <div>
                <label for="genre">Genre</label>
                <select id="genre" name="genre" required>
                    <option value="">Selectionnez</option>
                    <option value="M" <?= old('genre') === 'M' ? 'selected' : '' ?>>Masculin</option>
                    <option value="F" <?= old('genre') === 'F' ? 'selected' : '' ?>>Feminin</option>
                </select>
            </div>

            <div>
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
            </div>
        </div>

        <div style="margin-top: 16px;">
            <button type="submit">Continuer vers l etape 2</button>
        </div>
    </form>
</div>

<?= view('layout/footer') ?>
