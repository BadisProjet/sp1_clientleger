<?php
$estEdition = !empty($laLecon) && is_array($laLecon);
$typeValeur = $estEdition ? (string)($laLecon['type_de_lecon'] ?? '') : '';
$typesLecons = ['Code', 'Conduite', 'Simulation', 'Révision'];
?>
<p style="text-align:left;max-width:720px;margin:0 auto 10px;"><a href="index.php?page=6">← Retour à la liste</a></p>
<h3><?= $estEdition ? 'Modifier une leçon' : "Ajouter une leçon" ?></h3>
<form method="post" action="" style="max-width:720px;margin:0 auto;">
    <table>
        <tr>
            <td>Type de leçon :</td>
            <td>
                <select name="type_lecon" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($typesLecons as $t): ?>
                        <option value="<?= htmlspecialchars($t) ?>" <?= $typeValeur === $t ? 'selected' : '' ?>><?= htmlspecialchars($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Titre :</td>
            <td><input type="text" name="titre" maxlength="32" required value="<?= $estEdition ? htmlspecialchars((string)($laLecon['titre'] ?? '')) : '' ?>"></td>
        </tr>
        <tr>
            <td>Description :</td>
            <td><textarea name="description" rows="4" cols="50" maxlength="255" placeholder="Objectifs, durée, contenu..."><?= $estEdition ? htmlspecialchars((string)($laLecon['description'] ?? '')) : '' ?></textarea></td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
            <input type="hidden" name="idlecon" value="<?= (int)$laLecon['idlecon'] ?>">
        <?php endif; ?>
    </table>
</form>
