<?php $pageIconImg = 'lecon4.png'; $pageTitle = 'Gestion des leçons'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
if (peutGererContenu()) {
    if (isset($_POST["Valider"])) {
        $unControleur->insertLecon($_POST);
        header("Location: index.php?page=6");
        exit();
    }
    if (isset($_POST["Modifier"])) {
        $unControleur->updateLecon($_POST);
        header("Location: index.php?page=6");
        exit();
    }

    $laLecon = null;
    $afficherFormulaire = false;

    if (isset($_GET['action'], $_GET['idlecon'])) {
        $action = $_GET['action'];
        $idlecon = $_GET['idlecon'];
        if ($action === 'sup') {
            $unControleur->deleteLecon($idlecon);
            header("Location: index.php?page=6");
            exit();
        }
        if ($action === 'edit') {
            $laLecon = $unControleur->selectWhereLecon($idlecon);
            $afficherFormulaire = is_array($laLecon);
        }
    } elseif (isset($_GET['vue']) && $_GET['vue'] === 'ajout') {
        $afficherFormulaire = true;
    }

    if ($afficherFormulaire) {
        require_once("vue/vue_insert_lecon.php");
    }
}

if (isset($_POST['Filtrer'])) {
    $filtre = $_POST['filtre'];
} else {
    $filtre = "";
}
$lesLecons = $unControleur->selectAllLecons($filtre);

require_once("vue/vue_select_lecons.php");
?>
