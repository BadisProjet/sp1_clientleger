<?php
$estEdition = !empty($leMoniteur) && is_array($leMoniteur);
?>
<p style="text-align:left;max-width:520px;margin:0 auto 10px;"><a href="index.php?page=3">← Retour à la liste</a></p>
<h3><?= $estEdition ? 'Modifier un moniteur' : "Ajout d'un Moniteur" ?></h3>
<form method="post" action="">
    <table>
        <tr>
            <td>Nom :</td>
            <td><input type="text" name="nom" required value="<?= $estEdition ? htmlspecialchars((string)$leMoniteur['nom']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Prénom :</td>
            <td><input type="text" name="prenom" required value="<?= $estEdition ? htmlspecialchars((string)$leMoniteur['prenom']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Email :</td>
            <td><input type="email" name="email" required autocomplete="username" value="<?= $estEdition ? htmlspecialchars((string)$leMoniteur['email']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Mot de passe :</td>
            <td>
                <input type="password" name="mdp" autocomplete="new-password"
                    placeholder="<?= $estEdition ? 'Nouveau mot de passe (facultatif)' : 'Saisir le mot de passe' ?>"
                    <?= $estEdition ? '' : 'required' ?>>
            </td>
        </tr>
        <tr>
            <td>Téléphone :</td>
            <td><input type="text" name="numero_telephone" value="<?= $estEdition ? htmlspecialchars((string)($leMoniteur['numero_telephone'] ?? '')) : '' ?>"></td>
        </tr>
        <tr>
            <td>Responsable :</td>
            <td>
                <select name="idresponsable" required>
                    <?php
                    $lesResponsables = $unControleur->selectAllResponsables("");
                    foreach ($lesResponsables as $unResponsable) {
                        $selected = ($estEdition && isset($leMoniteur['idresponsable']) && (int)$leMoniteur['idresponsable'] === (int)$unResponsable['idresponsable']) ? 'selected' : '';
                        echo "<option value='" . (int)$unResponsable['idresponsable'] . "' $selected>" . htmlspecialchars($unResponsable['nom'] . ' ' . $unResponsable['prenom']) . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
        <input type="hidden" name="idmoniteur" value="<?= (int)$leMoniteur['idmoniteur'] ?>">
        <?php endif; ?>
    </table>
</form>
