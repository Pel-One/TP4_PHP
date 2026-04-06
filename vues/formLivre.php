<?php
$mode = $mode ?? "Ajouter";
$livre = $livre ?? new Livre();
$lesAuteurs = $lesAuteurs ?? Auteur::findAll();
$lesGenres = $lesGenres ?? Genre::findAll();
?>
<div class="container mt-5">
    <h2 class='pt-3 text-center'><?php echo $mode ?> un livre</h2>
    <form action="livres.php?action=valideForm" method="post" class="col-md-8 offset-md-2 border border-primary p-3 rounded">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for='isbn'>ISBN</label>
                    <input type="text" class='form-control' id='isbn' placeholder='Saisir l\'ISBN' name='isbn' value="<?php echo $livre->getIsbn(); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for='titre'>Titre</label>
                    <input type="text" class='form-control' id='titre' placeholder='Saisir le titre' name='titre' value="<?php echo $livre->getTitre(); ?>" required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for='prix'>Prix (€)</label>
                    <input type="number" step="0.01" class='form-control' id='prix' placeholder='0.00' name='prix' value="<?php echo $livre->getPrix(); ?>" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for='annee'>Année</label>
                    <input type="number" class='form-control' id='annee' placeholder='2024' name='annee' value="<?php echo $livre->getAnnee(); ?>" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for='langue'>Langue</label>
                    <input type="text" class='form-control' id='langue' placeholder='Français' name='langue' value="<?php echo $livre->getLangue(); ?>" required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for='editeur'>Éditeur</label>
                    <input type="text" class='form-control' id='editeur' placeholder='Saisir l\'éditeur' name='editeur' value="<?php echo $livre->getEditeur(); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for='numAuteur'>Auteur</label>
                    <select class='form-control' id='numAuteur' name='numAuteur' required>
                        <option value="">Sélectionner un auteur</option>
                        <?php foreach ($lesAuteurs as $auteur): ?>
                            <option value="<?php echo $auteur->numero; ?>" <?php echo ($livre->getNumAuteur() == $auteur->numero) ? 'selected' : ''; ?>>
                                <?php echo $auteur->nom . ' ' . $auteur->prenom; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for='numGenre'>Genre</label>
                    <select class='form-control' id='numGenre' name='numGenre' required>
                        <option value="">Sélectionner un genre</option>
                        <?php foreach ($lesGenres as $genre): ?>
                            <option value="<?php echo $genre->getNum(); ?>" <?php echo ($livre->getNumGenre() == $genre->getNum()) ? 'selected' : ''; ?>>
                                <?php echo $genre->getLibelle(); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <input type="hidden" id="num" name="num" value="<?php echo $livre->getNum(); ?>">
        <div class="row">
            <div class="col"> <a href="livres.php" class='btn btn-warning btn-block'>Revenir à la liste</a> </div>
            <div class="col"><button type='submit' class='btn btn-success btn-block'><?php echo $mode ?></button></div>
        </div>
    </form>
</div>
