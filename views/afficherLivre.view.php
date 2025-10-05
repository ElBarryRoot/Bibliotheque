<?php ob_start() ?>
<link rel="stylesheet" href="../../assets/css/bootstrap.css">
<div
    class="row justify-content-center align-items-center g-2"
>
    <div class="col"><img src="<?= URL ?>/public/images/<?= $livre->getImage();?>" alt=""></div>
    <div class="col"><?= $livre->getTitre(); ?></div>
    <div class="col"><p><?= $livre->getNbPages(); ?></p></div>
</div>
<?php
$content = ob_get_clean();
$titre = $livre->getTitre();
require 'template.php';

?>
