<?php
if (!function_exists('toto_datetime_local')) {
    function toto_datetime_local($v) {
        if ($v === null || $v === '') {
            return '';
        }
        return str_replace(' ', 'T', substr((string)$v, 0, 16));
    }
}
$estEdition = !empty($lePlanning) && is_array($lePlanning);
$lesLecons = $unControleur->selectAllLecons("");
$lesCandidats = $unControleur->selectAllCandidats("");
$lesMoniteurs = $unControleur->selectAllMoniteurs("");
$depsOk = !empty($lesLecons) && !empty($lesCandidats) && !empty($lesMoniteurs);
?>
<p style="text-align:left;max-width:760px;margin:0 auto 10px;"><a href="index.php?page=7">← Retour à la liste</a></p>
<h3><?= $estEdition ? 'Modifier un planning' : "Ajouter un planning" ?></h3>

<?php if (!$depsOk): ?>
    <p style="color:#b30000;max-width:760px;">
        Impossible de créer un planning : il faut au moins une leçon, un candidat et un moniteur.
    </p>
<?php else: ?>
<form method="post" action="" style="max-width:760px;margin:0 auto;">
    <table>
        <tr>
            <td>Leçon :</td>
            <td>
                <select name="idlecon" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($lesLecons as $uneLecon): ?>
                        <?php $selected = ($estEdition && isset($lePlanning['idlecon']) && (int)$lePlanning['idlecon'] === (int)$uneLecon['idlecon']) ? 'selected' : ''; ?>
                        <option value="<?= (int)$uneLecon['idlecon'] ?>" <?= $selected ?>><?= htmlspecialchars((string)($uneLecon['titre'] ?? 'Leçon sans titre')) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Candidat :</td>
            <td>
                <select name="idcandidat" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($lesCandidats as $unCandidat): ?>
                        <?php $selC = ($estEdition && isset($lePlanning['idcandidat']) && (int)$lePlanning['idcandidat'] === (int)$unCandidat['idcandidat']) ? 'selected' : ''; ?>
                        <option value="<?= (int)$unCandidat['idcandidat'] ?>" <?= $selC ?>><?= htmlspecialchars(trim((string)$unCandidat['nom'] . ' ' . (string)$unCandidat['prenom'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Moniteur :</td>
            <td>
                <select name="idmoniteur" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($lesMoniteurs as $unMoniteur): ?>
                        <?php $selM = ($estEdition && isset($lePlanning['idmoniteur']) && (int)$lePlanning['idmoniteur'] === (int)$unMoniteur['idmoniteur']) ? 'selected' : ''; ?>
                        <option value="<?= (int)$unMoniteur['idmoniteur'] ?>" <?= $selM ?>><?= htmlspecialchars(trim((string)$unMoniteur['nom'] . ' ' . (string)$unMoniteur['prenom'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Date et heure de début :</td>
            <td><input type="datetime-local" name="dateheuredebut" required value="<?= !$estEdition ? '' : htmlspecialchars(toto_datetime_local($lePlanning['dateheuredebut'] ?? '')) ?>"></td>
        </tr>
        <tr>
            <td>Date et heure de fin :</td>
            <td><input type="datetime-local" name="dateheuref" value="<?= !$estEdition ? '' : htmlspecialchars(toto_datetime_local($lePlanning['dateheuref'] ?? '')) ?>"></td>
        </tr>
        <tr>
            <td>État :</td>
            <td>
                <?php $etatCourant = $estEdition ? (string)($lePlanning['etat'] ?? 'en attente') : 'en attente'; ?>
                <select name="etat" required>
                    <option value="annule" <?= $etatCourant === 'annule' ? 'selected' : '' ?>>Annulé</option>
                    <option value="valide" <?= $etatCourant === 'valide' ? 'selected' : '' ?>>Validé</option>
                    <option value="en attente" <?= $etatCourant === 'en attente' ? 'selected' : '' ?>>En attente</option>
                </select>
            </td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
            <input type="hidden" name="idplanning" value="<?= (int)$lePlanning['idplanning'] ?>">
        <?php endif; ?>
    </table>
</form>
<?php endif; ?>
