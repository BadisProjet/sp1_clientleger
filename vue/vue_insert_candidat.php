<?php
$estEdition = !empty($leCandidat) && is_array($leCandidat);
?>
<p style="text-align:left;max-width:520px;margin:0 auto 10px;"><a href="index.php?page=2">← Retour à la liste</a></p>
<br>
<h3><?= $estEdition ? 'Modifier un candidat' : "Ajout d'un candidat" ?></h3>
<form method="post" action="">
    <table>
        <tr>
            <td> Nom du candidat : </td>
            <td> <input type="text" name="nom" required
                value="<?= $estEdition ? htmlspecialchars((string)$leCandidat['nom']) : '' ?>"></td>
        </tr>
        <tr>
            <td> Prénom du Candidat : </td>
            <td> <input type="text" name="prenom" required
                value="<?= $estEdition ? htmlspecialchars((string)$leCandidat['prenom']) : '' ?>"></td>
        </tr>
        <tr>
            <td> Age Candidat : </td>
            <td> <input type="text" name="age" required
                value="<?= $estEdition ? htmlspecialchars((string)$leCandidat['age']) : '' ?>"></td>
        </tr>
        <tr>
            <td> Email Candidat : </td>
            <td> <input type="email" name="email" required autocomplete="username"
                value="<?= $estEdition ? htmlspecialchars((string)$leCandidat['email']) : '' ?>"></td>
        </tr>
        <tr>
            <td> Mot de passe : </td>
            <td>
                <input type="password" name="mdp" autocomplete="new-password"
                    placeholder="<?= $estEdition ? 'Nouveau mot de passe (facultatif)' : 'Saisir le mot de passe' ?>"
                    <?= $estEdition ? '' : 'required' ?>>
            </td>
        </tr>
        <tr>
            <td> Tel Candidat : </td>
            <td> <input type="text" name="telephone"
                value="<?= $estEdition ? htmlspecialchars((string)($leCandidat['numero_telephone'] ?? '')) : '' ?>"></td>
        </tr>
        <tr>
            <td> <input type="reset" name="Annuler" value="Annuler"> </td>
            <td> <input type="submit"
                <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
        <input type="hidden" name="idcandidat" value="<?= (int)$leCandidat['idcandidat'] ?>">
        <?php endif; ?>
    </table>
</form>
