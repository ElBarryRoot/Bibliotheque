<?php ob_start() ?>

<link rel="stylesheet" href="../assets/css/bootstrap.css">
<form action="<?= URL ?>/livres/av" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" name="titre" id="" class="form-control"/>
        <label for="nbPage" class="form-label">Nombre de pages</label>
        <input type="number" name="nbPage" id="" class="form-control"/>
        <label for="image" class="form-label">Image</label>
        <input type="file" name="image" id="" class="form-control"/>
    </div>
    <button class="btn btn-primary" type="submit" name="valider">Validation</button>
</form>

<?php
$content = ob_get_clean();
$titre = "Ajouter un livre";
require 'template.php';
?>