<?php
$estEdition = !empty($leExamen) && is_array($leExamen);
$vehiculeSelectionne = $estEdition ? (string)($leExamen['vehicule'] ?? '') : '';
$candidatSelectionne = $estEdition ? (string)($leExamen['idcandidat'] ?? '') : '';
$moniteurSelectionne = $estEdition ? (string)($leExamen['idmoniteur'] ?? '') : '';
$typePermisSelectionne = $estEdition ? (string)($leExamen['type_de_permis'] ?? '') : '';
$typesPermis = ['B', 'A', 'AM', 'BE', 'C'];
$vehicules = $unControleur->selectAllVehicules("");
$candidats = $unControleur->selectAllCandidats("");
$moniteurs = $unControleur->selectAllMoniteurs("");
?>
<p style="text-align:left;max-width:720px;margin:0 auto 10px;"><a href="index.php?page=8">← Retour à la liste</a></p>
<h3><?= $estEdition ? 'Modifier un examen' : 'Ajouter un examen' ?></h3>

<?php if (empty($vehicules) || empty($candidats) || empty($moniteurs)): ?>
    <p style="color:#b30000;">Ajout impossible : il faut au moins un véhicule, un candidat et un moniteur pour créer un examen.</p>
<?php else: ?>
<form method="post" action="" style="max-width:720px;margin:0 auto;">
    <table>
        <tr>
            <td>Date et heure :</td>
            <td><input type="datetime-local" name="date_et_heure_examen" required value="<?= !$estEdition ? '' : htmlspecialchars(str_replace(' ', 'T', substr((string)($leExamen['date_et_heure_examen'] ?? ''), 0, 16))) ?>"></td>
        </tr>
        <tr>
            <td>Véhicule :</td>
            <td>
                <select name="idvehicule" required>
                    <option value="">-- Sélectionner un véhicule --</option>
                    <?php foreach ($vehicules as $unVehicule): ?>
                        <?php $immat = (string)($unVehicule['immatriculation'] ?? ''); ?>
                        <option value="<?= htmlspecialchars($immat) ?>" <?= $vehiculeSelectionne === $immat ? 'selected' : '' ?>>
                            <?= htmlspecialchars(trim((string)($unVehicule['marque'] ?? '') . ' ' . (string)($unVehicule['modele'] ?? '') . ' - ' . $immat)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Moniteur :</td>
            <td>
                <select name="idmoniteur" required>
                    <option value="">-- Sélectionner un moniteur --</option>
                    <?php foreach ($moniteurs as $unMoniteur): ?>
                        <?php $idMon = (string)($unMoniteur['idmoniteur'] ?? ''); ?>
                        <option value="<?= htmlspecialchars($idMon) ?>" <?= $moniteurSelectionne === $idMon ? 'selected' : '' ?>>
                            <?= htmlspecialchars(trim((string)($unMoniteur['nom'] ?? '') . ' ' . (string)($unMoniteur['prenom'] ?? ''))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Élève :</td>
            <td>
                <select name="idcandidat" required>
                    <option value="">-- Sélectionner un élève --</option>
                    <?php foreach ($candidats as $unCandidat): ?>
                        <?php $idCand = (string)($unCandidat['idcandidat'] ?? ''); ?>
                        <option value="<?= htmlspecialchars($idCand) ?>" <?= $candidatSelectionne === $idCand ? 'selected' : '' ?>>
                            <?= htmlspecialchars(trim((string)($unCandidat['nom'] ?? '') . ' ' . (string)($unCandidat['prenom'] ?? ''))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Type de permis :</td>
            <td>
                <select name="type_de_permis" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($typesPermis as $tp): ?>
                        <option value="<?= $tp ?>" <?= $typePermisSelectionne === $tp ? 'selected' : '' ?>>Permis <?= $tp ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
            <input type="hidden" name="idexamen" value="<?= (int)$leExamen['idexamen'] ?>">
        <?php endif; ?>
    </table>
</form>
<?php endif; ?>
