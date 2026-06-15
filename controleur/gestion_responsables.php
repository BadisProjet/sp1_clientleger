<?php $pageIconImg = 'tr_responsable.png'; $pageTitle = 'Gestion des responsables'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
if (peutGererContenu()) {
    if (isset($_POST["Valider"])) {
        $unControleur->insertResponsable($_POST);
        header("Location: index.php?page=4");
        exit();
    }
    if (isset($_POST["Modifier"])) {
        $unControleur->updateResponsable($_POST);
        header("Location: index.php?page=4");
        exit();
    }

    $leResponsable = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idresponsable'])) {
        $action = $_GET['action'];
        $idresponsable = $_GET['idresponsable'];
        if ($action === 'sup') {
            $unControleur->deleteResponsable($idresponsable);
            header("Location: index.php?page=4");
            exit();
        }
        if ($action === 'edit') {
            $leResponsable = $unControleur->selectWhereResponsable($idresponsable);
            $afficherFormulaire = is_array($leResponsable);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ($afficherFormulaire) {
        require_once("vue/vue_insert_responsable.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesResponsables = $unControleur->selectAllResponsables($filtre);

require_once("vue/vue_select_responsables.php");
?>
