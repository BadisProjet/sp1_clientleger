<h3> Liste des Moniteurs ( <?= (isset($lesMoniteurs)) ? count($lesMoniteurs) : '0' ?> )</h3>
<p class="list-hint">Cliquez sur une ligne pour ouvrir l’aperçu (cours et examens à venir).</p>

<form method="post">
    Filtrer par : <input type="text" name="filtre">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark table-interactive" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Moniteur</td>
            <td>Nom</td>
            <td>Prénom</td>
            <td>Email</td>
            <td>Téléphone</td>
            <td>Responsable</td>
            <td>Aperçu</td>
            <?php if (peutGererContenu()) { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($lesMoniteurs) && is_array($lesMoniteurs)) {
            foreach ($lesMoniteurs as $unMoniteur) {
                $ligneId = htmlspecialchars($unMoniteur['idmoniteur'] ?? '');
                echo "<tr class=\"table-row-clickable\" data-apercu-type=\"moniteur\" data-apercu-id=\"$ligneId\" role=\"button\" tabindex=\"0\">";
                echo "<td>" . $ligneId . "</td>";
                echo "<td>" . htmlspecialchars($unMoniteur['nom'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unMoniteur['prenom'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unMoniteur['email'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unMoniteur['numero_telephone'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($unMoniteur['idresponsable'] ?? '') . "</td>";
                echo "<td><a href=\"#\" class=\"link-voir-apercu\" data-apercu-type=\"moniteur\" data-apercu-id=\"$ligneId\">Voir &rarr;</a></td>";
                if (peutGererContenu()) {
                    echo "<td class=\"table-actions\" onclick=\"event.stopPropagation();\">";
                    echo "<a href='index.php?page=3&action=sup&idmoniteur=$ligneId'><img src='images/supprimer.png' height='30' width='30' alt='Supprimer'></a>";
                    echo "<a href='index.php?page=3&action=edit&idmoniteur=$ligneId'><img src='images/editer.png' height='30' width='30' alt='Modifier'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/vue_modal_apercu.php'; ?>
<script src="js/apercu-modal.js"></script>
<br>
