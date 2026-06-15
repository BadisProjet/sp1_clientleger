<?php $pageIconImg = 'planning2.png'; $pageTitle = 'Gestion des plannings'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
$planningError = '';

if (peutGererContenu()) {
    if (isset($_POST["Valider"]) || isset($_POST["Modifier"])) {
        if (isset($_POST["Valider"])) {
            $planningError = $unControleur->insertPlanning($_POST) ?? '';
        } else {
            $planningError = $unControleur->updatePlanning($_POST) ?? '';
        }

        if ($planningError === '') {
            header("Location: index.php?page=7");
            exit();
        }
    }

    $lePlanning = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idplanning'])) {
        $action = $_GET['action'];
        $idplanning = $_GET['idplanning'];
        if ($action === 'sup') {
            $unControleur->deletePlanning($idplanning);
            header("Location: index.php?page=7");
            exit();
        }
        if ($action === 'edit') {
            $lePlanning = $unControleur->selectWherePlanning($idplanning);
            $afficherFormulaire = is_array($lePlanning);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ((isset($_POST["Valider"]) || isset($_POST["Modifier"])) && $planningError !== '') {
        $afficherFormulaire = true;
        $lePlanning = isset($_POST['idplanning']) ? $_POST : null;
        if (!is_array($lePlanning) || empty($lePlanning)) {
            $lePlanning = $_POST;
        }
    }

    if ($afficherFormulaire) {
        if ($planningError !== '') {
            echo '<p class="alert-message alert-message--error">' . htmlspecialchars($planningError) . '</p>';
        }
        require_once("vue/vue_insert_planning.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesPlannings = $unControleur->selectAllPlannings($filtre);

require_once("vue/vue_select_plannings.php");
?>
