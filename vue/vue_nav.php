<?php
$typeUser = strtoupper($typeUser ?? '');
$ico = function ($file, $label) {
    return '<span class="nav-ico"><img src="images/' . htmlspecialchars($file) . '" width="22" height="22" alt=""><span>' . htmlspecialchars($label) . '</span></span>';
};
?>
<nav class="app-nav" id="navbar" aria-label="Navigation principale">
    <a class="app-nav__link app-nav__link--home" href="index.php?page=1">Tableau de bord</a>

    <?php if ($typeUser === 'RESPONSABLE' || $typeUser === 'MONITEUR'): ?>
    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('candidat.png', 'Candidats') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=2">Liste</a>
            <?php if ($typeUser === 'RESPONSABLE'): ?>
                <a href="index.php?page=2&vue=ajout">Ajouter</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($typeUser === 'RESPONSABLE'): ?>
    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('moniteur.png', 'Moniteurs') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=3">Liste</a>
            <a href="index.php?page=3&vue=ajout">Ajouter</a>
        </div>
    </div>
    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('tr_responsable.png', 'Responsables') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=4">Liste</a>
            <a href="index.php?page=4&vue=ajout">Ajouter</a>
        </div>
    </div>
    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('tr_vehicule.png', 'Véhicules') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=5">Liste</a>
            <a href="index.php?page=5&vue=ajout">Ajouter</a>
        </div>
    </div>
    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('lecon4.png', 'Leçons') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=6">Liste</a>
            <a href="index.php?page=6&vue=ajout">Ajouter</a>
        </div>
    </div>
    <?php endif; ?>

    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('planning2.png', 'Plannings') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=7">Liste</a>
            <?php if ($typeUser === 'RESPONSABLE'): ?>
                <a href="index.php?page=7&vue=ajout">Ajouter</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($typeUser === 'RESPONSABLE'): ?>
    <div class="nav-dropdown">
        <span class="nav-dropdown-trigger app-nav__trigger" tabindex="0"><?= $ico('examen2.png', 'Examens') ?></span>
        <div class="nav-dropdown-panel">
            <a href="index.php?page=8">Liste</a>
            <a href="index.php?page=8&vue=ajout">Ajouter</a>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($typeUser === 'CANDIDAT'): ?>
        <a class="app-nav__link" href="index.php?page=10"><?= $ico('planning2.png', 'Mes rendez-vous') ?></a>
    <?php endif; ?>

    <a class="app-nav__link app-nav__link--logout" href="index.php?page=9"><?= $ico('deconnexion_tr.png', 'Déconnexion') ?></a>
</nav>
