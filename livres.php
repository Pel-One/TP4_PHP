<?php
session_start();
require __DIR__ . '/modeles/monPdo.php';
require __DIR__ . '/modeles/livre.php';
require __DIR__ . '/modeles/auteur.php';
require __DIR__ . '/modeles/genre.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['num'])) {
    $livre = Livre::findById((int)$_GET['num']);
    if ($livre) {
        Livre::delete($livre);
    }
    header('Location: livres.php');
    exit();
}

if ($action === 'valideForm') {
    $livre = new Livre();
    $livre->setIsbn(trim($_POST['isbn'] ?? ''));
    $livre->setTitre(trim($_POST['titre'] ?? ''));
    $livre->setPrix((float)($_POST['prix'] ?? 0));
    $livre->setEditeur(trim($_POST['editeur'] ?? ''));
    $livre->setAnnee((int)($_POST['annee'] ?? 0));
    $livre->setLangue(trim($_POST['langue'] ?? ''));
    $livre->setNumAuteur((int)($_POST['numAuteur'] ?? 0));
    $livre->setNumGenre((int)($_POST['numGenre'] ?? 0));

    if (!empty($_POST['num'])) {
        $livre->setNum((int)$_POST['num']);
        Livre::update($livre);
    } else {
        Livre::add($livre);
    }
    header('Location: livres.php');
    exit();
}

if ($action === 'add') {
    $livre = new Livre();
    $lesAuteurs = Auteur::findAll();
    $lesGenres = Genre::findAll();
    include __DIR__ . '/vues/header.php';
    include __DIR__ . '/vues/messagesFlash.php';
    include __DIR__ . '/vues/formLivre.php';
    include __DIR__ . '/vues/footer.php';
    exit();
}

if ($action === 'update' && !empty($_GET['num'])) {
    $livre = Livre::findById((int)$_GET['num']);
    $lesAuteurs = Auteur::findAll();
    $lesGenres = Genre::findAll();
    include __DIR__ . '/vues/header.php';
    include __DIR__ . '/vues/messagesFlash.php';
    include __DIR__ . '/vues/formLivre.php';
    include __DIR__ . '/vues/footer.php';
    exit();
}

$lesLivres = Livre::findAll();

include __DIR__ . '/vues/header.php';
include __DIR__ . '/vues/messagesFlash.php';
include __DIR__ . '/vues/listeLivres.php';
include __DIR__ . '/vues/footer.php';
?>
