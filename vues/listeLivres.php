<?php
$lesLivres = Livre::findAll();
$lesAuteurs = Auteur::findAll();
$lesGenres = Genre::findAll();

// Créer des tableaux associatifs pour les lookups
$auteursLookup = [];
foreach ($lesAuteurs as $auteur) {
    $auteursLookup[$auteur->numero] = $auteur->nom . ' ' . $auteur->prenom;
}

$genresLookup = [];
foreach ($lesGenres as $genre) {
    $genresLookup[$genre->getNum()] = $genre->getLibelle();
}
?>
<div class="container mt-5">
    <div class="row pt-3">
        <div class="col-9"><h2>Liste des livres</h2></div>
        <div class="col-3"><a href="livres.php?action=add" class='btn btn-success'><i class="fas fa-plus-circle"></i> Créer un livre</a></div>
    </div>

    <table class="table table-hover table-striped">
        <thead>
            <tr class="d-flex">
                <th scope="col" class="col-md-1">Numéro</th>
                <th scope="col" class="col-md-2">ISBN</th>
                <th scope="col" class="col-md-3">Titre</th>
                <th scope="col" class="col-md-1">Prix</th>
                <th scope="col" class="col-md-2">Auteur</th>
                <th scope="col" class="col-md-2">Genre</th>
                <th scope="col" class="col-md-1">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lesLivres as $livre): ?>
                <tr class="d-flex">
                    <td class="col-md-1"><?php echo $livre->getNum(); ?></td>
                    <td class="col-md-2"><?php echo $livre->getIsbn(); ?></td>
                    <td class="col-md-3"><?php echo $livre->getTitre(); ?></td>
                    <td class="col-md-1"><?php echo number_format($livre->getPrix(), 2); ?> €</td>
                    <td class="col-md-2"><?php echo $auteursLookup[$livre->getNumAuteur()] ?? 'Inconnu'; ?></td>
                    <td class="col-md-2"><?php echo $genresLookup[$livre->getNumGenre()] ?? 'Inconnu'; ?></td>
                    <td class="col-md-1">
                        <a href="livres.php?action=update&num=<?php echo $livre->getNum(); ?>" class='btn btn-primary'><i class='far fa-edit'></i></a>
                        <a href='#modalSuppression' data-toggle='modal' data-message='Voulez vous supprimer ce livre ?' data-suppression='livres.php?action=delete&num=<?php echo $livre->getNum(); ?>' class='btn btn-danger'><i class='far fa-trash-alt'></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
