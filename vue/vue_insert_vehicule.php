<?php
$estEdition = !empty($leVehicule) && is_array($leVehicule);
?>
<p style="text-align:left;max-width:520px;margin:0 auto 10px;"><a href="index.php?page=5">← Retour à la liste</a></p>
<h3><?= $estEdition ? 'Modifier un véhicule' : "Ajout d'un Véhicule" ?></h3>
<form method="post" action="">
    <table>
        <tr>
            <td>Marque :</td>
            <td><input type="text" name="marque" required value="<?= $estEdition ? htmlspecialchars((string)$leVehicule['marque']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Modèle :</td>
            <td><input type="text" name="modele" required value="<?= $estEdition ? htmlspecialchars((string)$leVehicule['modele']) : '' ?>"></td>
        </tr>
        <tr>
            <td>Immatriculation :</td>
            <td><input type="text" name="immatriculation" required value="<?= $estEdition ? htmlspecialchars((string)$leVehicule['immatriculation']) : '' ?>"></td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= $estEdition ? 'name="Modifier" value="Modifier"' : 'name="Valider" value="Valider"' ?>></td>
        </tr>
        <?php if ($estEdition): ?>
        <input type="hidden" name="idvehicule" value="<?= (int)$leVehicule['idvehicule'] ?>">
        <?php endif; ?>
    </table>
</form>
