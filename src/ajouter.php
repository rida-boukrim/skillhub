<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    $titre = trim($_POST['titre']);

    if (empty($titre)) {
        $errors[] = "Le titre est obligatoire";
    }
    $descriptione = trim($_POST['descriptione']);
    if(empty($descriptione)){
        $errors[]= "descriptione";
    }
    $formateur = trim($_POST['formateur']);
    if(empty($formateur)){
        $errors[]= "formateur";
    }


    $duree = $_POST['duree'];

    if ($duree <= 0) {
        $errors[] = "La duree doit etre superieure a 0";
    }
    if (empty($errors)) {

        $stmt = $dataBaseConnection->prepare(
            'INSERT INTO formations
            (titre, descriptione, categorie, formateur, niveau,
            duree, prix, date_debut, place, imagee, statut)

            VALUES
            (:titre, :descriptione, :categorie, :formateur, :niveau,
            :duree, :prix, :date_debut, :place, :imagee, :statut)'
        );

        $stmt->execute([
            'titre' => $titre,
            'descriptione' => $descriptione,
            'categorie' => $_POST['categorie'],
            'formateur' => $formateur,
            'niveau' => $_POST['niveau'],
            'duree' => $duree,
            'prix' => $_POST['prix'],
            'date_debut' => $_POST['date_debut'],
            'place' => $_POST['place'],
            'imagee' => trim($_POST['imagee']),
            'statut' => $_POST['statut']
        ]);

        header('Location: index.php');
        exit;

    } else {
        $_SESSION['errors'] = $errors;
        header('Location: create.php');
        exit;
    }
}