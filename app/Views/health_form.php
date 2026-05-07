<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations de santé</title>
</head>

<body>
    <h1>Informations de santé</h1>
    <br>
    <h2>Taille (cm)</h2>
    <form action="/save_details" method="post">
        <input type="number" name="taille" id="taille" step="0.01">
        <h2>Poids (kg)</h2>
        <input type="number" name="poids" id="poids" step="0.01">
        <br>
        <h2>Objectif</h2>
        <select name="objectif" id="objectif">
            <option value="#">Choisir une option </option>
            <?php foreach ($objectifs as $objectifs): ?>
                <option value="<?= $objectifs['id']  ?>"><?= $objectifs['libelle']  ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        <input type="submit" value="Soumettre">
    </form>

</body>

</html>