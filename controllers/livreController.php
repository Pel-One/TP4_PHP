<?php
$action = $_GET['action'] ?? 'list';

switch($action){
    case 'list' :
        $lesLivres = Livre::findAll();
        include(__DIR__ . '/../vues/listeLivres.php');
    break;
    case 'add' :
        $mode = "Ajouter";
        $lesAuteurs = Auteur::findAll();
        $lesGenres = Genre::findAll();
        include(__DIR__ . '/../vues/formLivre.php');
    break;
    case 'update' :
        $mode = "Modifier";
        $livre = Livre::findById($_GET['num']);
        $lesAuteurs = Auteur::findAll();
        $lesGenres = Genre::findAll();
        include(__DIR__ . '/../vues/formLivre.php');
    break;
    case 'delete' :
        $livre = Livre::findById($_GET['num']);
        $nb = Livre::delete($livre);
        if ($nb == 1){
            $_SESSION['message'] = ["success" => "Le livre a bien été supprimé"];
        } else {
            $_SESSION['message'] = ["danger" => "Le livre n'a pas été supprimé"];
        }
        header('location: livres.php');
        exit();
    break;
    case 'valideForm' :
        $livre = new Livre();
        if(empty($_POST['num'])){ // cas d'une création
            $livre->setIsbn($_POST['isbn']);
            $livre->setTitre($_POST['titre']);
            $livre->setPrix($_POST['prix']);
            $livre->setEditeur($_POST['editeur']);
            $livre->setAnnee($_POST['annee']);
            $livre->setLangue($_POST['langue']);
            $livre->setNumAuteur($_POST['numAuteur']);
            $livre->setNumGenre($_POST['numGenre']);
            $nb = Livre::add($livre);
            $message = "ajouté";
        } else { // cas d'une modification
            $livre->setNum($_POST['num']);
            $livre->setIsbn($_POST['isbn']);
            $livre->setTitre($_POST['titre']);
            $livre->setPrix($_POST['prix']);
            $livre->setEditeur($_POST['editeur']);
            $livre->setAnnee($_POST['annee']);
            $livre->setLangue($_POST['langue']);
            $livre->setNumAuteur($_POST['numAuteur']);
            $livre->setNumGenre($_POST['numGenre']);
            $nb = Livre::update($livre);
            $message = "modifié";
        }

        if ($nb == 1){
            $_SESSION['message'] = ["success" => "Le livre a bien été $message"];
        } else {
            $_SESSION['message'] = ["danger" => "Le livre n'a pas été $message"];
        }
        header('location: livres.php');
    break;
}
?>
