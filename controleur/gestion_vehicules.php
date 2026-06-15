<?php $pageIconImg = 'tr_vehicule.png'; $pageTitle = 'Gestion des véhicules'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
if (peutGererContenu()) {
    if (isset($_POST["Valider"])) {
        $unControleur->insertVehicule($_POST);
        header("Location: index.php?page=5");
        exit();
    }
    if (isset($_POST["Modifier"])) {
        $unControleur->updateVehicule($_POST);
        header("Location: index.php?page=5");
        exit();
    }

    $leVehicule = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idvehicule'])) {
        $action = $_GET['action'];
        $idvehicule = $_GET['idvehicule'];
        if ($action === 'sup') {
            $unControleur->deleteVehicule($idvehicule);
            header("Location: index.php?page=5");
            exit();
        }
        if ($action === 'edit') {
            $leVehicule = $unControleur->selectWhereVehicule($idvehicule);
            $afficherFormulaire = is_array($leVehicule);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ($afficherFormulaire) {
        require_once("vue/vue_insert_vehicule.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesVehicules = $unControleur->selectAllVehicules($filtre);

require_once("vue/vue_select_vehicules.php");
?>
