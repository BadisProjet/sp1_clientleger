<h3> Gestion de la flotte - Liste des Véhicules ( <?= (isset($lesVehicules)) ? count($lesVehicules) : '0' ?> )</h3>

<form method="post">
    Filtrer par : <input type="text" name="filtre">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Véhicule</td>
            <td>Marque</td>
            <td>Modèle</td>
            <td>Immatriculation</td>
            <?php if (peutGererContenu()) { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($lesVehicules) && is_array($lesVehicules)) {
            foreach ($lesVehicules as $unVehicule) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($unVehicule['idvehicule'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unVehicule['marque'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unVehicule['modele'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unVehicule['immatriculation'] ?? '') . "</td>";
                if (peutGererContenu()) {
                    $ligneId = htmlspecialchars($unVehicule['idvehicule'] ?? '');
                    echo "<td>";
                    echo "<a href='index.php?page=5&action=sup&idvehicule=$ligneId'><img src='images/supprimer.png' height='30' width='30'></a>";
                    echo "<a href='index.php?page=5&action=edit&idvehicule=$ligneId'><img src='images/editer.png' height='30' width='30'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>
<br><br><br>