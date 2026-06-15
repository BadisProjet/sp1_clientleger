<?php
/**
 * Variables attendues :
 * - $personne (array) fiche candidat ou moniteur
 * - $prochainsCours (array)
 * - $typePersonne : 'candidat' | 'moniteur'
 * - $retourUrl (string)
 */
$nomComplet = trim(
    htmlspecialchars((string)($personne['prenom'] ?? '')) . ' ' .
    htmlspecialchars((string)($personne['nom'] ?? ''))
);
$email = htmlspecialchars((string)($personne['email'] ?? ''));
$nbCours = is_array($prochainsCours) ? count($prochainsCours) : 0;
$libelle = $typePersonne === 'moniteur' ? 'moniteur' : 'candidat';
?>
<div class="cours-detail">
    <p class="cours-detail__back">
        <a href="<?= htmlspecialchars($retourUrl) ?>" class="btn-link-back">&larr; Retour à la liste</a>
    </p>

    <div class="cours-detail__header">
        <div>
            <h3>Prochains cours — <?= $nomComplet ?></h3>
            <p class="cours-detail__meta">
                <?= ucfirst($libelle) ?>
                <?php if ($email !== '') { ?> · <?= $email ?><?php } ?>
            </p>
        </div>
        <span class="cours-detail__count"><?= (int)$nbCours ?> cours · <?= (int)(is_array($prochainsExamens ?? null) ? count($prochainsExamens) : 0) ?> examen(s)</span>
    </div>

    <h4 class="cours-detail__section-title">Prochains cours</h4>
    <table class="table-cours">
        <thead>
            <tr>
                <td>Leçon</td>
                <td>Type</td>
                <td><?= $typePersonne === 'moniteur' ? 'Candidat' : 'Moniteur' ?></td>
                <td>Début</td>
                <td>Fin</td>
                <td>État</td>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($prochainsCours) && is_array($prochainsCours)) {
                foreach ($prochainsCours as $cours) {
                    $titre = htmlspecialchars((string)($cours['titre'] ?? '—'));
                    $typeLecon = htmlspecialchars((string)($cours['type_de_lecon'] ?? '—'));
                    if ($typePersonne === 'moniteur') {
                        $tiers = htmlspecialchars(trim(
                            (string)($cours['prenom_candidat'] ?? '') . ' ' . (string)($cours['nom_candidat'] ?? '')
                        ));
                    } else {
                        $tiers = htmlspecialchars(trim(
                            (string)($cours['prenom_moniteur'] ?? '') . ' ' . (string)($cours['nom_moniteur'] ?? '')
                        ));
                    }
                    $debut = htmlspecialchars((string)($cours['dateheuredebut'] ?? ''));
                    $fin = htmlspecialchars((string)($cours['dateheuref'] ?? '—'));
                    $etat = htmlspecialchars((string)($cours['etat'] ?? 'en attente'));
                    $etatClass = 'etat-badge etat-badge--' . preg_replace('/\s+/', '-', strtolower($etat));
                    echo '<tr>';
                    echo "<td><strong>$titre</strong></td>";
                    echo "<td>$typeLecon</td>";
                    echo "<td>$tiers</td>";
                    echo "<td>$debut</td>";
                    echo "<td>$fin</td>";
                    echo "<td><span class=\"$etatClass\">$etat</span></td>";
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" class="cours-detail__empty">Aucun cours à venir pour ce ' . $libelle . '.</td></tr>';
            }
            ?>
        </tbody>
    </table>

    <?php
    $examens = $prochainsExamens ?? array();
    $nbExamens = is_array($examens) ? count($examens) : 0;
    ?>
    <h4 class="cours-detail__section-title">Prochains examens</h4>
    <table class="table-cours">
        <thead>
            <tr>
                <td>Date</td>
                <td>Permis</td>
                <td>Véhicule</td>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($nbExamens > 0) {
                foreach ($examens as $ex) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars((string)($ex['date_examen'] ?? $ex['date_et_heure_examen'] ?? '')) . '</td>';
                    echo '<td>' . htmlspecialchars((string)($ex['type_de_permis'] ?? '—')) . '</td>';
                    echo '<td>' . htmlspecialchars((string)($ex['vehicule'] ?? '—')) . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="3" class="cours-detail__empty">Aucun examen à venir.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>
