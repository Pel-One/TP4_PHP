<?php
$lesGenres = Genre::findAll();
?>
<div class="container mt-5">
    <div class="row pt-3">
        <div class="col-9"><h2>Liste des genres</h2></div>
        <div class="col-3"><a href="genres.php?action=add" class='btn btn-success'><i class="fas fa-plus-circle"></i> Créer un genre</a></div>
    </div>

    <table class="table table-hover table-striped">
        <thead>
            <tr class="d-flex">
                <th scope="col" class="col-md-2">Numéro</th>
                <th scope="col" class="col-md-8">Libellé</th>
                <th scope="col" class="col-md-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lesGenres as $genre): ?>
                <tr class="d-flex">
                    <td class="col-md-2"><?php echo $genre->getNum(); ?></td>
                    <td class="col-md-8"><?php echo $genre->getLibelle(); ?></td>
                    <td class="col-md-2">
                        <a href="genres.php?action=update&num=<?php echo $genre->getNum(); ?>" class='btn btn-primary'><i class='far fa-edit'></i></a>
                        <a href='#modalSuppression' data-toggle='modal' data-message='Voulez vous supprimer ce genre ?' data-suppression='genres.php?action=delete&num=<?php echo $genre->getNum(); ?>' class='btn btn-danger'><i class='far fa-trash-alt'></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
