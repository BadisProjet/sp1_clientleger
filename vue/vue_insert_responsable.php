<?php
$estEdition = !empty($leResponsable) && is_array($leResponsable);
?>
<p style="text-align:left;max-width:520px;margin:0 auto 10px;"><a href="index.php?page=4">← Retour à la liste</a></p>
<h3><?= $estEdition ? 'Modifier un responsable' : "Ajout d'un Responsable" ?></h3>
<form method="post" action="">
    <table>
        <tr>
            <td>Nom :</td>
            <td><input type="text" name="nom" required value="<?= $estEdition ? htmlspecialchars((string)$leResponsable['nom']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Prénom :</td>
            <td><input type="text" name="prenom" required value="<?= $estEdition ? htmlspecialchars((string)$leResponsable['prenom']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Email :</td>
            <td><input type="email" name="email" required autocomplete="username" value="<?= $estEdition ? htmlspecialchars((string)$leResponsable['email']) : '' ?>"></td>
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
            <td><input type="text" name="telephone" value="<?= $estEdition ? htmlspecialchars((string)($leResponsable['numero_telephone'] ?? '')) : '' ?>"></td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
        <input type="hidden" name="idresponsable" value="<?= (int)$leResponsable['idresponsable'] ?>">
        <?php endif; ?>
    </table>
</form>
