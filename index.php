<?php
session_start();
define("URL", str_replace("index.php", "", (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[PHP_SELF]"));
require_once 'controllers/LivresController.php';

$livreControllers = new LivresController;

if (empty($_GET['page'])) {
    require "views/accueil.view.php";
} else {
    $URL = explode("/", filter_var($_GET['page']), FILTER_SANITIZE_URL);
    switch ($URL[0]) {
        case "accueil":
            require_once "views/accueil.view.php";
            break;
        case "livres":
            if (empty($URL[1])) {
                $livreControllers->affichageLivres();
            } else if ($URL[1] === 'l') {
                $livreControllers->afficherLivre($URL[2]);
            } else if ($URL[1] === 'a') {
                echo $livreControllers->ajoutLivre();
            } else if ($URL[1] === 'm') {
                $livreControllers->modificationLivre($URL[2]);
            } else if ($URL[1] === 's') {
                echo $livreControllers->supprimerLivre($URL[2]);
            } else if ($URL[1] === 'av') {
                echo $livreControllers->ajoutLivreValidation();
            } else if ($URL[1] === 'mv') {
                echo $livreControllers->modificationValidation();
            } else {
                require 'views/error.view.php';
            }
            break;
        default:
            require 'views/error.view.php';
    }
}
