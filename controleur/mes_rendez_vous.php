<?php $pageIconImg = 'planning2.png'; $pageTitle = 'Mes prochains rendez-vous'; require_once(__DIR__ . '/../vue/vue_page_title.php'); ?>

<?php
$idcandidat = $_SESSION['iduser'];
$personne = $unControleur->selectWhereCandidat($idcandidat);
if (!is_array($personne)) {
    $personne = [
        'nom' => $_SESSION['nom'] ?? '',
        'prenom' => $_SESSION['prenom'] ?? '',
        'email' => $_SESSION['email'] ?? '',
    ];
}
$prochainsCours = $unControleur->selectPlanningsByCandidat($idcandidat);
if (!is_array($prochainsCours)) {
    $prochainsCours = [];
}
$prochainsExamens = $unControleur->selectExamensByCandidat($idcandidat);
if (!is_array($prochainsExamens)) {
    $prochainsExamens = [];
}
$typePersonne = 'candidat';
$retourUrl = 'index.php?page=1';

require_once('vue/vue_prochains_cours.php');
?>
