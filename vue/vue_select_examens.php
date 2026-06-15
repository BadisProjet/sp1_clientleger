<h3> Liste des Examens ( <?= (isset($lesExamens)) ? count($lesExamens) : '0' ?> )</h3>

<form method="post">
    Filtrer par : <input type="text" name="filtre">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Examen</td>
            <td>Date et Heure</td>
            <td>Véhicule</td>
            <td>Élève</td>
            <td>Type de Permis</td>
            <?php if (peutGererContenu()) { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($lesExamens) && is_array($lesExamens)) {
            foreach ($lesExamens as $unExamen) {
                $ide = htmlspecialchars((string)($unExamen['idexamen'] ?? ''));
                echo "<tr>";
                echo "<td>" . $ide . "</td>";
                echo "<td>" . htmlspecialchars((string)($unExamen['date_et_heure_examen'] ?? '')) . "</td>";
                echo "<td>" . htmlspecialchars((string)($unExamen['vehicule'] ?? '')) . "</td>";
                $nomCandidat = trim((string)($unExamen['candidat_nom'] ?? '') . ' ' . (string)($unExamen['candidat_prenom'] ?? ''));
                if ($nomCandidat === '') {
                    $nomCandidat = isset($unExamen['idcandidat']) ? ('Candidat #' . $unExamen['idcandidat']) : '';
                }
                echo "<td>" . htmlspecialchars($nomCandidat) . "</td>";
                echo "<td>" . htmlspecialchars((string)($unExamen['type_de_permis'] ?? '')) . "</td>";
                if (peutGererContenu()) {
                    echo "<td>";
                    echo "<a href='index.php?page=8&action=sup&idexamen=" . $ide . "'><img src='images/supprimer.png' height='30' width='30'></a>";
                    echo "<a href='index.php?page=8&action=edit&idexamen=" . $ide . "'><img src='images/editer.png' height='30' width='30'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>
<br><br><br>