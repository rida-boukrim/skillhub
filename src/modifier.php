<?php
require_once __DIR__ . '/db.php';

$id = $_POST['id'];

$stmt = $dataBaseConnection->prepare(
    'UPDATE formations SET
        titre = :titre,
        descriptione = :descriptione,
        categorie = :categorie,
        formateur = :formateur,
        niveau = :niveau,
        duree = :duree,
        prix = :prix,
        date_debut = :date_debut,
        place = :place,
        imagee = :imagee,
        statut = :statut
    WHERE id = :id'
);
$stmt->execute([
    'titre' => $_POST['titre'],
    'descriptione' => $_POST['descriptione'],
    'categorie' => $_POST['categorie'],
    'formateur' => $_POST['formateur'],
    'niveau' => $_POST['niveau'],
    'duree' => $_POST['duree'],
    'prix' => $_POST['prix'],
    'date_debut' => $_POST['date_debut'],
    'place' => $_POST['place'],
    'imagee' => $_POST['imagee'],
    'statut' => $_POST['statut'],
    'id' => $id
]);

header('Location: index.php');
exit;