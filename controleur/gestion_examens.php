<?php $pageIconImg = 'examen2.png'; $pageTitle = 'Gestion des examens'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
$examenError = '';

if (peutGererContenu()) {
    if (isset($_POST["Valider"]) || isset($_POST["Modifier"])) {
        if (isset($_POST["Valider"])) {
            $examenError = $unControleur->insertExamen($_POST) ?? '';
        } else {
            $examenError = $unControleur->updateExamen($_POST) ?? '';
        }

        if ($examenError === '') {
            header("Location: index.php?page=8");
            exit();
        }
    }

    $leExamen = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idexamen'])) {
        $action = $_GET['action'];
        $idexamen = $_GET['idexamen'];
        if ($action === 'sup') {
            $unControleur->deleteExamen($idexamen);
            header("Location: index.php?page=8");
            exit();
        }
        if ($action === 'edit') {
            $leExamen = $unControleur->selectWhereExamen($idexamen);
            $afficherFormulaire = is_array($leExamen);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ((isset($_POST["Valider"]) || isset($_POST["Modifier"])) && $examenError !== '') {
        $afficherFormulaire = true;
        $leExamen = $_POST;
        if (isset($_POST['idexamen'])) {
            $leExamen['idexamen'] = (int)$_POST['idexamen'];
        }
    }

    if ($afficherFormulaire) {
        if ($examenError !== '') {
            echo '<p class="alert-message alert-message--error">' . htmlspecialchars($examenError) . '</p>';
        }
        require_once("vue/vue_insert_examen.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesExamens = $unControleur->selectAllExamens($filtre);

require_once("vue/vue_select_examens.php");
?>
