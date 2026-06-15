<?php $pageIconImg = 'candidat.png'; $pageTitle = 'Gestion des candidats'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
if (peutGererContenu()) {
    if (isset($_POST["Valider"])) {
        $unControleur->insertCandidat($_POST);
        header("Location: index.php?page=2");
        exit();
    }
    if (isset($_POST["Modifier"])) {
        $unControleur->updateCandidat($_POST);
        header("Location: index.php?page=2");
        exit();
    }

    $leCandidat = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idcandidat'])) {
        $action = $_GET['action'];
        $idcandidat = $_GET['idcandidat'];
        if ($action === 'sup') {
            $unControleur->deleteCandidat($idcandidat);
            header("Location: index.php?page=2");
            exit();
        }
        if ($action === 'edit') {
            $leCandidat = $unControleur->selectWhereCandidat($idcandidat);
            $afficherFormulaire = is_array($leCandidat);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ($afficherFormulaire) {
        require_once("vue/vue_insert_candidat.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesCandidats = $unControleur->selectAllCandidats($filtre);
require_once("vue/vue_select_candidats.php");
?>