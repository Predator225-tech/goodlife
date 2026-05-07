<?= view('layout/header', ['title' => 'Profil sante']) ?>

<?php $objectifs = $objectifs ?? []; ?>

<div class="card">
    <h1>Inscription - Etape 2</h1>
    <p class="muted">Saisissez vos mesures pour calculer votre IMC automatiquement.</p>

    <?= view('layout/flash') ?>

    <form id="healthForm" action="<?= site_url('/front/health') ?>" method="post">
        <div class="grid">
            <div>
                <label for="taille">Taille (cm)</label>
                <input type="number" name="taille" id="taille" step="0.01" value="<?= old('taille') ?>" required>
            </div>
            <div>
                <label for="poids">Poids (kg)</label>
                <input type="number" name="poids" id="poids" step="0.01" value="<?= old('poids') ?>" required>
            </div>
            <div>
                <label for="id_objectif">Objectif</label>
                <select name="id_objectif" id="id_objectif" required>
                    <option value="">Selectionnez un objectif</option>
                    <?php foreach ($objectifs as $objectif): ?>
                        <option value="<?= esc((string) ($objectif['id'] ?? '')) ?>" <?= old('id_objectif') == ($objectif['id'] ?? '') ? 'selected' : '' ?>>
                            <?= esc((string) ($objectif['libelle'] ?? '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="kpi">
                <strong>IMC calcule:</strong>
                <div id="imcResult">-</div>
            </div>
        </div>

        <div style="margin-top: 16px;">
            <button type="submit">Generer mon programme</button>
        </div>
    </form>
</div>

<script>
    const tailleInput = document.getElementById('taille');
    const poidsInput = document.getElementById('poids');
    const imcResult = document.getElementById('imcResult');

    const computeImc = async () => {
        const taille = tailleInput.value;
        const poids = poidsInput.value;

        if (!taille || !poids) {
            imcResult.textContent = '-';
            return;
        }

        const payload = new URLSearchParams({
            taille,
            poids
        });

        const response = await fetch('<?= site_url('/front/health/imc') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
            },
            body: payload.toString()
        });

        const data = await response.json();
        imcResult.textContent = data.success ? data.imc : 'Erreur';
    };

    tailleInput.addEventListener('input', computeImc);
    poidsInput.addEventListener('input', computeImc);
</script>

<?= view('layout/footer') ?>
