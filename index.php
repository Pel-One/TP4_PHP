<?php ob_start();
session_start();
include __DIR__ . '/modeles/Continent.php';
include __DIR__ . '/modeles/monPdo.php';
include __DIR__ . '/vues/header.php';
include __DIR__ . '/vues/messagesFlash.php';

$uc = empty($_GET['uc']) ? "accueil" : $_GET['uc'];

switch($uc){
    case 'accueil' :
        include(__DIR__ . '/vues/accueil.php');
        break;
    case 'continents' :
        include(__DIR__ . '/controllers/continentController.php');
        break;
}
include (__DIR__ . '/vues/footer.php');
?>
