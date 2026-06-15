<h3> Liste des Leçons ( <?= (isset($lesLecons)) ? count($lesLecons) : '0' ?> )</h3>

<form method="post">
    Filtrer par : <input type="text" name="filtre">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Leçon</td>
            <td>Type de Leçon</td>
            <td>Description</td>
            <td>Titre</td>
            <?php if (peutGererContenu()) { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($lesLecons) && is_array($lesLecons)) {
            foreach ($lesLecons as $uneLecon) {
                $idl = htmlspecialchars((string)($uneLecon['idlecon'] ?? ''));
                echo "<tr>";
                echo "<td>" . $idl . "</td>";
                echo "<td>" . htmlspecialchars((string)($uneLecon['type_de_lecon'] ?? '')) . "</td>";
                echo "<td>" . htmlspecialchars((string)($uneLecon['description'] ?? '')) . "</td>";
                echo "<td>" . htmlspecialchars((string)($uneLecon['titre'] ?? '')) . "</td>";
                if (peutGererContenu()) {
                    echo "<td>";
                    echo "<a href='index.php?page=6&action=sup&idlecon=" . $idl . "'><img src='images/supprimer.png' height='30' width='30'></a>";
                    echo "<a href='index.php?page=6&action=edit&idlecon=" . $idl . "'><img src='images/editer.png' height='30' width='30'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>
<br><br><br>