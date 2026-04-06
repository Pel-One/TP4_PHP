<?php
$lesContinents = Continent::findAll();
?>
<div class="container mt-5">
    <div class="row pt-3">
        <div class="col-9"><h2>Liste des continents</h2></div>
        <div class="col-3"><a href="index.php?uc=continents&action=add" class='btn btn-success'><i class="fas fa-plus-circle"></i> Créer un continent</a></div>
    </div>

    <table class="table table-hover table-striped">
        <thead>
            <tr class="d-flex">
                <th scope="col" class="col-md-2">Numéro</th>
                <th scope="col" class="col-md-5">Libellé</th>
                <th scope="col" class="col-md-5">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lesContinents as $continent): ?>
                <tr class="d-flex">
                    <td class="col-md-2"><?php echo $continent->getNum(); ?></td>
                    <td class="col-md-5"><?php echo $continent->getLibelle(); ?></td>
                    <td class="col-md-5">
                        <a href="index.php?uc=continents&action=update&num=<?php echo $continent->getNum(); ?>" class='btn btn-primary'><i class='far fa-edit'></i></a>
                        <a href='#modalSuppression' data-toggle='modal' data-message='Voulez vous supprimer ce continent ?' data-suppression='index.php?uc=continents&action=delete&num=<?php echo $continent->getNum(); ?>' class='btn btn-danger'><i class='far fa-trash-alt'></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
