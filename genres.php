<?php
session_start();
require __DIR__ . '/modeles/monPdo.php';
require __DIR__ . '/modeles/genre.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'delete' && !empty($_GET['num'])) {
    $genre = Genre::findById((int)$_GET['num']);
    if ($genre) {
        Genre::delete($genre);
    }
    header('Location: genres.php');
    exit();
}

if ($action === 'valideForm') {
    $genre = new Genre();
    $genre->setLibelle(trim($_POST['libelle'] ?? ''));

    if (!empty($_POST['num'])) {
        $genre->setNum((int)$_POST['num']);
        Genre::update($genre);
    } else {
        Genre::add($genre);
    }
    header('Location: genres.php');
    exit();
}

if ($action === 'add') {
    $genre = new Genre();
    include __DIR__ . '/vues/header.php';
    include __DIR__ . '/vues/messagesFlash.php';
    include __DIR__ . '/vues/formGenre.php';
    include __DIR__ . '/vues/footer.php';
    exit();
}

if ($action === 'update' && !empty($_GET['num'])) {
    $genre = Genre::findById((int)$_GET['num']);
    include __DIR__ . '/vues/header.php';
    include __DIR__ . '/vues/messagesFlash.php';
    include __DIR__ . '/vues/formGenre.php';
    include __DIR__ . '/vues/footer.php';
    exit();
}

$lesGenres = Genre::findAll();

include __DIR__ . '/vues/header.php';
include __DIR__ . '/vues/messagesFlash.php';
include __DIR__ . '/vues/listeGenres.php';
include __DIR__ . '/vues/footer.php';
?>
