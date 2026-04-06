<?php
$mode = $mode ?? "Ajouter";
$genre = $genre ?? new Genre();
?>
<div class="container mt-5">
    <h2 class='pt-3 text-center'><?php echo $mode ?> un genre</h2>
    <form action="genres.php?action=valideForm" method="post" class="col-md-6 offset-md-3 border border-primary p-3 rounded">
        <div class="form-group">
            <label for='libelle'>Libellé</label>
            <input type="text" class='form-control' id='libelle' placeholder='Saisir le libellé' name='libelle' value="<?php echo $genre->getLibelle(); ?>" required>
        </div>
        <input type="hidden" id="num" name="num" value="<?php echo $genre->getNum(); ?>">
        <div class="row">
            <div class="col"> <a href="genres.php" class='btn btn-warning btn-block'>Revenir à la liste</a> </div>
            <div class="col"><button type='submit' class='btn btn-success btn-block'><?php echo $mode ?></button></div>
        </div>
    </form>
</div>
