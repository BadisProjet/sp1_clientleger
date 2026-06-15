<?php
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Non connecté'));
    exit;
}

$type = $_GET['type'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$apercu = $unControleur->getApercuPersonne($type, $id);
if ($apercu === null) {
    http_response_code(404);
    echo json_encode(array('error' => 'Personne introuvable'));
    exit;
}

$p = $apercu['personne'];
echo json_encode(array(
    'type' => $apercu['type'],
    'personne' => array(
        'id' => $p[$apercu['type'] === 'moniteur' ? 'idmoniteur' : 'idcandidat'] ?? $id,
        'nom' => $p['nom'] ?? '',
        'prenom' => $p['prenom'] ?? '',
        'email' => $p['email'] ?? '',
    ),
    'cours' => $apercu['cours'],
    'examens' => $apercu['examens'],
), JSON_UNESCAPED_UNICODE);
