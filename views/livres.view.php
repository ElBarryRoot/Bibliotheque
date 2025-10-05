<?php

ob_start()

?>
<?php if(!empty($_SESSION['alert'])) : ?>
    <div class="alert text-center alert-<?= $_SESSION['alert']['type'] ?>">
        <?= $_SESSION['alert']['msg'] ?>
    </div>
    
<?php unset($_SESSION['alert']); endif; ?>
<link rel="stylesheet" href="fontawesome-free-6.5.1-web/css/all.css">
<div class="row">
    <div class="col-1 offset-10 mb-2">
        <!-- Modal trigger button -->
        <a href="<?= URL ?>livres/a" class="btn btn-primary btn-lg">Ajouter</a>
    </div>
    <table class="table text-white">
        <tr class="table-dark">
            <th>Image</th>
            <th>Titre</th>
            <th>Nombre de page</th>
            <th>Action</th>
        </tr>
        <?php foreach ($livres as $livre) : ?>
            <tr>
                <td class="align-middle"><img src="public/images/<?= $livre->getImage() ?>" alt="livre" width="60px"></td>
                <td class="align-middle"><?= $livre->getTitre() ?></td>
                <td class="align-middle"><?= $livre->getNbPages() ?></td>
                <td class="align-middle text-warning">
                    <a href="<?= URL ?>livres/l/<?= $livre->getId() ?>"><i class="fas fa-eye fs-30 me-3"></i></a>
                    <a href="<?= URL ?>livres/m/<?= $livre->getId() ?>"><i class="fas fa-pen-to-square fs-30"></i></a>
                    <form class="ms-2" action="<?= URL ?>livres/s/<?= $livre->getId() ?>" method="POST" onsubmit="return confirm('Voulez-vous supprimer ?')">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-trash-can fs-30"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php
    $content = ob_get_clean();
    $titre = "Livres de la bibliotheque";
    require 'template.php';
    ?>