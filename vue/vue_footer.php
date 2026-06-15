<?php
$annee = (int)date('Y');
$roleAffiche = strtoupper(trim((string)($_SESSION['role'] ?? $_SESSION['type_user'] ?? '')));
$libellesRole = array(
    'RESPONSABLE' => 'Responsable',
    'MONITEUR' => 'Moniteur',
    'CANDIDAT' => 'Candidat',
    'ADMIN' => 'Administrateur',
    'USER' => 'Utilisateur',
);
$roleLabel = $libellesRole[$roleAffiche] ?? $roleAffiche;
$nomSession = trim(htmlspecialchars((string)($_SESSION['prenom'] ?? '') . ' ' . (string)($_SESSION['nom'] ?? '')));
$emailSession = htmlspecialchars((string)($_SESSION['email'] ?? ''));
$connecte = isset($_SESSION['email']);
?>
<footer class="app-footer">
    <div class="app-footer__inner">
        <div class="app-footer__block app-footer__brand-col">
            <img class="app-footer__logo" src="images/logor.png" width="64" height="64" alt="">
            <p class="app-footer__brand">Toto École</p>
            <p class="app-footer__desc">Application de gestion interne — candidats, plannings et examens.</p>
            <p class="app-footer__copy">&copy; <?= $annee ?> Toto École. Usage réservé au personnel autorisé.</p>
        </div>

        <?php if ($connecte): ?>
        <div class="app-footer__block app-footer__links">
            <p class="app-footer__label">Accès rapide</p>
            <nav class="app-footer__nav" aria-label="Liens de gestion">
                <?php if (in_array($roleAffiche, array('RESPONSABLE', 'MONITEUR'), true)): ?>
                    <a href="index.php?page=2">Candidats</a>
                <?php endif; ?>
                <?php if ($roleAffiche === 'RESPONSABLE'): ?>
                    <a href="index.php?page=3">Moniteurs</a>
                    <a href="index.php?page=7">Plannings</a>
                    <a href="index.php?page=8">Examens</a>
                <?php endif; ?>
                <?php if ($roleAffiche === 'MONITEUR'): ?>
                    <a href="index.php?page=7">Plannings</a>
                <?php endif; ?>
                <?php if ($roleAffiche === 'CANDIDAT'): ?>
                    <a href="index.php?page=10">Mes rendez-vous</a>
                <?php endif; ?>
                <a href="index.php?page=1">Tableau de bord</a>
            </nav>
        </div>

        <div class="app-footer__block app-footer__session">
            <p class="app-footer__label">Session</p>
            <p class="app-footer__user"><?= $nomSession !== '' ? $nomSession : $emailSession ?></p>
            <?php if ($emailSession !== '' && $nomSession !== ''): ?>
                <p class="app-footer__email"><?= $emailSession ?></p>
            <?php endif; ?>
            <p class="app-footer__role"><?= htmlspecialchars($roleLabel) ?></p>
            <a class="app-footer__logout" href="index.php?page=9">Se déconnecter</a>
        </div>
        <?php else: ?>
        <div class="app-footer__block">
            <p class="app-footer__label">Connexion</p>
            <p class="app-footer__desc">Connectez-vous pour accéder aux modules de gestion.</p>
        </div>
        <?php endif; ?>
    </div>
</footer>
