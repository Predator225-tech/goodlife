<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d inscription</title>
</head>

<body>
    <h1>Formulaire d'inscription</h1>
    <br>
    <?php if (session()->getFlashdata('success')): ?>
        <p style="color: green;"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('register') ?>" method="post">
        <h2>Nom</h2>
        <input type="text" name="nom" id="nom" value="<?= old('nom') ?>">
        <h2>Email</h2>
        <input type="email" name="email" id="email" value="<?= old('email') ?>">
        <br>

        <h2>Mot de passe</h2>
        <input type="password" name="mdp" id="mdp">
        <button type="button" id="btn" onclick="displayPassword()">Afficher</button>

        <br>
        <h2>Genre</h2>
        <select name="genre" id="genre">
            <option value="">Choisir genre</option>
            <option value="M" <?= old('genre') === 'M' ? 'selected' : '' ?>>Masculin</option>
            <option value="F" <?= old('genre') === 'F' ? 'selected' : '' ?>>Féminin</option>
        </select>
        <br>
        <input type="submit" value="Créer un compte ">
    </form>
    <script>
        function displayPassword() {
            var x = document.getElementById("mdp");
            var btn = document.getElementById("btn");
            if (x.type === "password") {
                x.type = "text";
                btn.textContent = "Cacher";
            } else {
                x.type = "password";
            }
        }
    </script>
</body>

</html>