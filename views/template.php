<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- style -->
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/fonts/css/all.css">
    <title>Document</title>
</head>

<body>

    <nav class="navbar navbar-expand navbar-light bg-dark">
        <div class="container ">
            <a class="navbar-brand text-white" href="#">Bibliotheque</a>
            <ul class="navbar-nav me-auto mt-2 mt-lg-0 ">
                <li class="nav-item">
                    <a class="nav-link active text-white" href="<?= URL ?>accueil" aria-current="page">Accueil
                        <span class="visually-hidden">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= URL ?>livres">Livres</a>
                </li>
            </ul>
        </div>
    </nav>

    
    <div class="container">
        <h1 class="rounded border border-primary p-2 m-2 text-center text-white bg-info"><?= $titre ?></h1>
        <?= $content ?>
    </div>



















</body>
<!-- js -->
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/bootstrap.bundle.js"></script>

</html>