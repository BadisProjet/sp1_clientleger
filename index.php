<?php
ob_start(); // Active la mise en mémoire tampon des sorties pour autoriser les redirections (header) n'importe où
session_start();

if (!function_exists('peutGererContenu')) {
    function peutGererContenu(): bool {
        $r = strtoupper(trim((string)($_SESSION['role'] ?? $_SESSION['type_user'] ?? '')));
        return in_array($r, ['ADMIN', 'RESPONSABLE'], true);
    }
}

require_once("controleur/controleur.class.php");
$unControleur = new Controleur();

$loginError = "";

if (isset($_POST["Connexion"])) {
    $email = trim($_POST["email"] ?? "");
    $mdp = trim($_POST["mdp"] ?? "");

    $unUser = $unControleur->verifConnexion($email, $mdp);
    if ($unUser) {
        $_SESSION["nom"] = $unUser["nom"];
        $_SESSION["prenom"] = $unUser["prenom"];
        $_SESSION["email"] = $unUser["email"];
        $roleNorm = strtoupper(trim((string)($unUser["type_user"] ?? '')));
        $_SESSION["type_user"] = $roleNorm;
        $_SESSION["role"] = $roleNorm;
        if (!empty($unUser['idcandidat'])) {
            $_SESSION['iduser'] = $unUser['idcandidat'];
        } elseif (!empty($unUser['idresponsable'])) {
            $_SESSION['iduser'] = $unUser['idresponsable'];
        } elseif (!empty($unUser['idmoniteur'])) {
            $_SESSION['iduser'] = $unUser['idmoniteur'];
        } else {
            $_SESSION['iduser'] = $unUser['iduser'] ?? ($unUser["id" . strtolower($unUser["type_user"])] ?? null);
        }
        header("Location: index.php?page=1");
        exit();
    } else {
        $loginError = "Veuillez vérifier vos identifiants.";
    }
}

if (isset($_GET['page']) && $_GET['page'] === '9') {
    session_destroy();
    header("Location: index.php");
    exit();
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

if (isset($_SESSION['email']) && isset($_GET['ajax']) && $_GET['ajax'] === 'apercu') {
    require_once('controleur/ajax_apercu.php');
    exit;
}

$connecte = isset($_SESSION['email']);
$typeUser = $connecte ? strtoupper($_SESSION['type_user'] ?? '') : '';
$libellesRole = array(
    'RESPONSABLE' => 'Responsable',
    'MONITEUR' => 'Moniteur',
    'CANDIDAT' => 'Candidat',
    'ADMIN' => 'Administrateur',
    'USER' => 'Utilisateur',
);
$roleLabel = $libellesRole[$typeUser] ?? $typeUser;
$nomUtilisateur = trim((string)($_SESSION['prenom'] ?? '') . ' ' . (string)($_SESSION['nom'] ?? ''));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $connecte ? 'Gestion — Toto École' : 'Connexion — Toto École' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="<?= $connecte ? 'page-app' : 'page-auth' ?>">

<?php if ($connecte): ?>
<header class="app-header">
    <div class="app-header__glow" aria-hidden="true"></div>
    <div class="app-header__inner">
        <a class="app-header__brand app-header__brand--logo-only" href="index.php?page=1" title="Toto École — Accueil">
            <img class="app-header__logo" src="images/logor.png" width="96" height="96" alt="Toto École">
        </a>
        <div class="app-header__user">
            <span class="app-header__name"><?= htmlspecialchars($nomUtilisateur !== '' ? $nomUtilisateur : (string)$_SESSION['email']) ?></span>
            <span class="app-header__role"><?= htmlspecialchars($roleLabel) ?></span>
        </div>
    </div>
</header>
<?php require_once('vue/vue_nav.php'); ?>
<?php else: ?>
<div class="auth-shell">
    <aside class="auth-shell__brand" aria-hidden="false">
        <div class="auth-shell__brand-inner">
            <img class="auth-shell__logo" src="images/logor.png" width="220" height="220" alt="Toto École">
            <h1 class="auth-shell__title">Toto École</h1>
            <p class="auth-shell__tagline">Plateforme de gestion pour votre auto-école</p>
            <ul class="auth-shell__features">
                <li>Candidats &amp; moniteurs</li>
                <li>Plannings &amp; examens</li>
                <li>Suivi en temps réel</li>
            </ul>
        </div>
    </aside>
    <div class="auth-shell__main">
<?php endif; ?>

<main class="app-main<?= $connecte ? '' : ' app-main--auth' ?>">
    <?php
    if (!$connecte) {
        if ($loginError) {
            echo '<p class="alert-message alert-message--error">' . htmlspecialchars($loginError) . '</p>';
        }
        require_once("vue/vue_connexion.php");
    } else {
        switch ($page) {
            case 1:
                require_once("controleur/home.php");
                break;
            case 2:
                require_once("controleur/gestion_candidats.php");
                break;
            case 3:
                require_once("controleur/gestion_moniteurs.php");
                break;
            case 4:
                require_once("controleur/gestion_responsables.php");
                break;
            case 5:
                require_once("controleur/gestion_vehicules.php");
                break;
            case 6:
                require_once("controleur/gestion_lecons.php");
                break;
            case 7:
                require_once("controleur/gestion_plannings.php");
                break;
            case 8:
                require_once("controleur/gestion_examens.php");
                break;
            case 10:
                require_once("controleur/mes_rendez_vous.php");
                break;
            default:
                require_once("controleur/home.php");
                break;
        }
    }
    ?>
</main>

<?php if (!$connecte): ?>
    </div>
</div>
<?php endif; ?>

<?php require_once('vue/vue_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
ob_end_flush(); // On libère et affiche tout le contenu HTML généré
?>