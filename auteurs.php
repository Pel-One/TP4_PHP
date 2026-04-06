<?php
session_start();
require __DIR__ . '/modeles/monPdo.php';
require __DIR__ . '/modeles/Auteur.php';
require __DIR__ . '/modeles/nationalite.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['num'])) {
    $auteur = Auteur::findById((int)$_GET['num']);
    if ($auteur) {
        Auteur::delete($auteur);
    }
    header('Location: auteurs.php');
    exit();
}

if ($action === 'valideForm') {
    $auteur = new Auteur();
    $auteur->setNom(trim($_POST['nom'] ?? ''));
    $auteur->setPrenom(trim($_POST['prenom'] ?? ''));
    $numNationalite = !empty($_POST['nationalite']) ? (int)$_POST['nationalite'] : null;
    $auteur->setNumNationalite($numNationalite);

    if (!empty($_POST['num'])) {
        $auteur->setNum((int)$_POST['num']);
        Auteur::update($auteur);
    } else {
        Auteur::add($auteur);
    }
    header('Location: auteurs.php');
    exit();
}

$req = MonPdo::getInstance()->prepare('SELECT * FROM nationalite ORDER BY libelle');
$req->setFetchMode(PDO::FETCH_OBJ);
$req->execute();
$lesNationalites = $req->fetchAll();

if ($action === 'add') {
    $auteur = new Auteur();
    include __DIR__ . '/vues/header.php';
    include __DIR__ . '/vues/messagesFlash.php';
    include __DIR__ . '/vues/formAuteur.php';
    include __DIR__ . '/vues/footer.php';
    exit();
}

if ($action === 'update' && !empty($_GET['num'])) {
    $auteur = Auteur::findById((int)$_GET['num']);
    include __DIR__ . '/vues/header.php';
    include __DIR__ . '/vues/messagesFlash.php';
    include __DIR__ . '/vues/formAuteur.php';
    include __DIR__ . '/vues/footer.php';
    exit();
}

$motClef = trim($_GET['motClef'] ?? '');
$numNationalite = !empty($_GET['nationalite']) ? (int)$_GET['nationalite'] : null;
$lesAuteurs = Auteur::findAll($motClef, $numNationalite);

include __DIR__ . '/vues/header.php';
include __DIR__ . '/vues/messagesFlash.php';
include __DIR__ . '/vues/listeAuteurs.php';
include __DIR__ . '/vues/footer.php';
?>
