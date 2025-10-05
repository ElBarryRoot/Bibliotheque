<?php ob_start() ?>


ici c'est le contenu de la page d'accueil

<?php
$content = ob_get_clean();
$titre = "Bibliotheque MVC";
require 'template.php';
?>
