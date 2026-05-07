<?= view('layout/header', ['title' => 'Connexion']) ?>

<div style="max-width: 420px; margin: 60px auto;">
    <div class="card">
        <h1 style="text-align: center;">Connexion</h1>
        <p class="muted" style="text-align: center;">Accedez a votre compte CommeJ\'aime</p>

        <?= view('layout/flash') ?>

        <form action="<?= site_url('/auth/login') ?>" method="post">
            <div style="margin-bottom: 16px;">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
            </div>

            <div style="margin-bottom: 16px; display: none;" id="adminCodeDiv">
                <label for="admin_code">Code admin</label>
                <input type="password" id="admin_code" name="admin_code" placeholder="Laissez vide si utilisateur normal">
            </div>

            <div style="margin-bottom: 16px;">
                <button type="submit" style="width: 100%;">Se connecter</button>
            </div>

            <div style="text-align: center;">
                <p class="muted">Pas encore inscrit? <a href="<?= site_url('/auth/register') ?>">Creer un compte</a></p>
            </div>
        </form>
    </div>
</div>

<script>
    const emailInput = document.getElementById('email');
    const adminCodeDiv = document.getElementById('adminCodeDiv');
    
    emailInput.addEventListener('blur', function() {
        const email = this.value.toLowerCase();
        if (email.includes('admin')) {
            adminCodeDiv.style.display = 'block';
        } else {
            adminCodeDiv.style.display = 'none';
        }
    });
</script>

<?= view('layout/footer') ?>
