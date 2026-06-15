<h3> Liste des Responsables ( <?= (isset($lesResponsables)) ? count($lesResponsables) : '0' ?> )</h3>

<form method="post">
    Filtrer par : <input type="text" name="filtre">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Responsable</td>
            <td>Nom</td>
            <td>Prénom</td>
            <td>Email</td>
            <td>Téléphone</td>
            <?php if (peutGererContenu()) { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($lesResponsables) && is_array($lesResponsables)) {
            foreach ($lesResponsables as $unResponsable) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($unResponsable['idresponsable'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unResponsable['nom'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unResponsable['prenom'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unResponsable['email'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unResponsable['numero_telephone'] ?? '') . "</td>";
                if (peutGererContenu()) {
                    $ligneId = htmlspecialchars($unResponsable['idresponsable'] ?? '');
                    echo "<td>";
                    echo "<a href='index.php?page=4&action=sup&idresponsable=$ligneId'><img src='images/supprimer.png' height='30' width='30'></a>";
                    echo "<a href='index.php?page=4&action=edit&idresponsable=$ligneId'><img src='images/editer.png' height='30' width='30'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>
<br><br><br>