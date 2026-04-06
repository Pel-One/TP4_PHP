<div class="container mt-5 pt-5">
    <div class="row mb-3">
        <div class="col-md-8">
            <h1>Liste des auteurs</h1>
        </div>
        <div class="col-md-4 text-right">
            <a href="auteurs.php?action=add" class="btn btn-success">Ajouter un auteur</a>
        </div>
    </div>

    <form action="auteurs.php" method="get" class="form-inline mb-4">
        <input type="hidden" name="action" value="search">
        <div class="form-group mr-2">
            <input type="text" name="motClef" class="form-control" placeholder="Nom ou prénom" value="<?php echo htmlspecialchars($motClef ?? ''); ?>">
        </div>
        <div class="form-group mr-2">
            <select name="nationalite" class="form-control">
                <option value="0">Toutes les nationalités</option>
                <?php foreach ($lesNationalites as $nationalite): ?>
                    <option value="<?php echo $nationalite->num; ?>" <?php echo (isset($numNationalite) && $nationalite->num == $numNationalite) ? 'selected' : ''; ?>><?php echo htmlspecialchars($nationalite->libelle); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nom</th>
                <th scope="col">Prénom</th>
                <th scope="col">Nationalité</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($lesAuteurs)): ?>
                <tr>
                    <td colspan="5" class="text-center">Aucun auteur trouvé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($lesAuteurs as $auteur): ?>
                    <tr>
                        <td><?php echo $auteur->numero; ?></td>
                        <td><?php echo htmlspecialchars($auteur->nom); ?></td>
                        <td><?php echo htmlspecialchars($auteur->prenom); ?></td>
                        <td><?php echo htmlspecialchars($auteur->nationalite ?? 'Non renseignée'); ?></td>
                        <td>
                            <a href="auteurs.php?action=update&num=<?php echo $auteur->numero; ?>" class="btn btn-sm btn-primary">Modifier</a>
                            <a href="auteurs.php?action=delete&num=<?php echo $auteur->numero; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet auteur ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
