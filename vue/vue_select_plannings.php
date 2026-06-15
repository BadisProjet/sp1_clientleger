<h3> Liste des Plannings ( <?= (isset($lesPlannings) && is_array($lesPlannings)) ? count($lesPlannings) : '0' ?> )</h3>

<form method="post">
    Filtrer par : <input type="text" name="filtre" placeholder="Leçon, candidat, moniteur, état...">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Planning</td>
            <td>Leçon</td>
            <td>Candidat</td>
            <td>Moniteur</td>
            <td>Date et Heure de Début</td>
            <td>Date et Heure de Fin</td>
            <td>État</td>
            <?php if (peutGererContenu()) { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($lesPlannings) && is_array($lesPlannings)) {
            foreach ($lesPlannings as $unPlanning) {
                $idp = htmlspecialchars((string)($unPlanning['idplanning'] ?? ''));
                $leconNom = (string)($unPlanning['lecon_titre'] ?? ('Leçon #' . ($unPlanning['idlecon'] ?? '')));
                $candidatNom = trim((string)($unPlanning['candidat_nom'] ?? '') . ' ' . (string)($unPlanning['candidat_prenom'] ?? ''));
                if ($candidatNom === '') {
                    $candidatNom = 'Candidat #' . (string)($unPlanning['idcandidat'] ?? '');
                }
                $moniteurNom = trim((string)($unPlanning['moniteur_nom'] ?? '') . ' ' . (string)($unPlanning['moniteur_prenom'] ?? ''));
                if ($moniteurNom === '') {
                    $moniteurNom = 'Moniteur #' . (string)($unPlanning['idmoniteur'] ?? '');
                }

                echo "<tr>";
                echo "<td>" . $idp . "</td>";
                echo "<td>" . htmlspecialchars($leconNom) . "</td>";
                echo "<td>" . htmlspecialchars($candidatNom) . "</td>";
                echo "<td>" . htmlspecialchars($moniteurNom) . "</td>";
                echo "<td>" . htmlspecialchars((string)($unPlanning['dateheuredebut'] ?? '')) . "</td>";
                echo "<td>" . htmlspecialchars((string)($unPlanning['dateheuref'] ?? '')) . "</td>";
                echo "<td>" . htmlspecialchars((string)($unPlanning['etat'] ?? '')) . "</td>";
                if (peutGererContenu()) {
                    echo "<td>";
                    echo "<a href='index.php?page=7&action=sup&idplanning=" . $idp . "'><img src='images/supprimer.png' height='30' width='30'></a>";
                    echo "<a href='index.php?page=7&action=edit&idplanning=" . $idp . "'><img src='images/editer.png' height='30' width='30'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>Aucun planning trouvé.</td></tr>";
        }
        ?>
    </tbody>
</table>
<br><br><br>
