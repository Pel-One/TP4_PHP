<div class="container mt-5 pt-5">
    <h1><?php echo ($action === 'update') ? 'Modifier' : 'Ajouter'; ?> un auteur</h1>
    <form action="auteurs.php?action=valideForm" method="post" class="col-md-6 p-3 bg-light rounded">
        <input type="hidden" name="num" value="<?php echo $auteur->getNum() ?? ''; ?>">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" value="<?php echo htmlspecialchars($auteur->getNom() ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control" value="<?php echo htmlspecialchars($auteur->getPrenom() ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="nationalite">Nationalité</label>
            <select id="nationalite" name="nationalite" class="form-control">
                <option value="0">Aucune</option>
                <?php foreach ($lesNationalites as $nationalite): ?>
                    <option value="<?php echo $nationalite->num; ?>" <?php echo ($auteur->getNumNationalite() == $nationalite->num) ? 'selected' : ''; ?>><?php echo htmlspecialchars($nationalite->libelle); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group d-flex justify-content-between">
            <a href="auteurs.php" class="btn btn-secondary">Retour à la liste</a>
            <button type="submit" class="btn btn-success"><?php echo ($action === 'update') ? 'Enregistrer' : 'Ajouter'; ?></button>
        </div>
    </form>
</div>
