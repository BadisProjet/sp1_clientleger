<?php $pageIconImg = 'moniteur.png'; $pageTitle = 'Gestion des moniteurs'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
if (peutGererContenu()) {
    if (isset($_POST["Valider"])) {
        $unControleur->insertMoniteur($_POST);
        header("Location: index.php?page=3");
        exit();
    }
    if (isset($_POST["Modifier"])) {
        $unControleur->updateMoniteur($_POST);
        header("Location: index.php?page=3");
        exit();
    }

    $leMoniteur = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idmoniteur'])) {
        $action = $_GET['action'];
        $idmoniteur = $_GET['idmoniteur'];
        if ($action === 'sup') {
            $unControleur->deleteMoniteur($idmoniteur);
            header("Location: index.php?page=3");
            exit();
        }
        if ($action === 'edit') {
            $leMoniteur = $unControleur->selectWhereMoniteur($idmoniteur);
            $afficherFormulaire = is_array($leMoniteur);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ($afficherFormulaire) {
        require_once("vue/vue_insert_moniteur.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesMoniteurs = $unControleur->selectAllMoniteurs($filtre);
require_once("vue/vue_select_moniteurs.php");
?>
