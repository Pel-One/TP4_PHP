<?php
$action = $_GET['action'] ?? 'list';

switch($action){
    case 'list' :
        $lesGenres = Genre::findAll();
        include(__DIR__ . '/../vues/listeGenres.php');
    break;
    case 'add' :
        $mode = "Ajouter";
        include(__DIR__ . '/../vues/formGenre.php');
    break;
    case 'update' :
        $mode = "Modifier";
        $genre = Genre::findById($_GET['num']);
        include(__DIR__ . '/../vues/formGenre.php');
    break;
    case 'delete' :
        $genre = Genre::findById($_GET['num']);
        $nb = Genre::delete($genre);
        if ($nb == 1){
            $_SESSION['message'] = ["success" => "Le genre a bien été supprimé"];
        } else {
            $_SESSION['message'] = ["danger" => "Le genre n'a pas été supprimé"];
        }
        header('location: genres.php');
        exit();
    break;
    case 'valideForm' :
        $genre = new Genre();
        if(empty($_POST['num'])){ // cas d'une création
            $genre->setLibelle($_POST['libelle']);
            $nb = Genre::add($genre);
            $message = "ajouté";
        } else { // cas d'une modification
            $genre->setNum($_POST['num']);
            $genre->setLibelle($_POST['libelle']);
            $nb = Genre::update($genre);
            $message = "modifié";
        }

        if ($nb == 1){
            $_SESSION['message'] = ["success" => "Le genre a bien été $message"];
        } else {
            $_SESSION['message'] = ["danger" => "Le genre n'a pas été $message"];
        }
        header('location: genres.php');
    break;
}
?>
