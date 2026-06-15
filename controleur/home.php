<?php
$typeUser = strtoupper($_SESSION['type_user'] ?? '');
$nom = htmlspecialchars(trim((string)($_SESSION['prenom'] ?? '') . ' ' . (string)($_SESSION['nom'] ?? '')));
$cards = array(
    array('page' => 2, 'img' => 'candidat.png', 'title' => 'Candidats', 'desc' => 'Liste et suivi des élèves', 'roles' => array('RESPONSABLE', 'MONITEUR')),
    array('page' => 3, 'img' => 'moniteur.png', 'title' => 'Moniteurs', 'desc' => 'Équipe pédagogique', 'roles' => array('RESPONSABLE')),
    array('page' => 7, 'img' => 'planning2.png', 'title' => 'Plannings', 'desc' => 'Cours et créneaux', 'roles' => array('RESPONSABLE', 'MONITEUR')),
    array('page' => 8, 'img' => 'examen2.png', 'title' => 'Examens', 'desc' => 'Passages et permis', 'roles' => array('RESPONSABLE')),
    array('page' => 5, 'img' => 'tr_vehicule.png', 'title' => 'Véhicules', 'desc' => 'Parc automobile', 'roles' => array('RESPONSABLE')),
    array('page' => 6, 'img' => 'lecon4.png', 'title' => 'Leçons', 'desc' => 'Types de séances', 'roles' => array('RESPONSABLE')),
    array('page' => 10, 'img' => 'planning2.png', 'title' => 'Mes rendez-vous', 'desc' => 'Cours et examens à venir', 'roles' => array('CANDIDAT')),
);
?>
<div class="dashboard">
    <section class="dashboard-hero">
        <img class="dashboard-hero__logo" src="images/logor.png" width="120" height="120" alt="">
        <div class="dashboard-hero__content">
            <p class="dashboard-hero__eyebrow">Tableau de bord</p>
            <h2>Bonjour, <?= $nom ?></h2>
            <p>Pilotez l'activité de l'auto-école depuis un seul espace.</p>
        </div>
    </section>

    <div class="dashboard__grid">
        <?php foreach ($cards as $c): ?>
            <?php if (in_array($typeUser, $c['roles'], true)): ?>
            <a class="dashboard__card" href="index.php?page=<?= (int)$c['page'] ?>">
                <img class="dashboard__card-icon" src="images/<?= htmlspecialchars($c['img']) ?>" width="40" height="40" alt="">
                <span class="dashboard__card-title"><?= htmlspecialchars($c['title']) ?></span>
                <span class="dashboard__card-desc"><?= htmlspecialchars($c['desc']) ?></span>
            </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
