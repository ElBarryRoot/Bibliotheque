<?php
// Initialisation des variables d'erreur
$error_message = "";
$username = "";
$email = "";

// Validation côté serveur
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Regex pour valider les données
    $usernamePattern = "/^[a-zA-Z]+$/";  // Lettres et chiffres
    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";  // Email valide

    // Validation du nom d'utilisateur
    if (!preg_match($usernamePattern, $username)) {
        $error_message .= "Le nom d'utilisateur doit contenir uniquement des lettres et des chiffres.<br>";
    }

    // Validation de l'email
    if (!preg_match($emailPattern, $email)) {
        $error_message .= "L'email est invalide. Veuillez entrer un email valide.<br>";
    }

    // Si aucune erreur, soumettre les données
    if (empty($error_message)) {
        // Ici, vous pouvez procéder avec l'enregistrement ou autre action (par exemple, insertion en base de données)
        echo "Données valides, formulaire soumis avec succès!";
        // Vous pouvez fermer la modale ici si tout est valide avec du JavaScript, ou autre action
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Modale avec Validation</title>
    <style>
        /* Style de la modale */
        .modal {
            display: none; /* Masqué par défaut */
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow: auto;
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        /* Style du bouton de fermeture */
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<!-- Bouton pour ouvrir la modale -->
<button id="openModalBtn">Ouvrir la modale</button>

<!-- La modale -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Formulaire de validation</h2>

        <form method="POST" id="modalForm">
            <label for="username">Nom d'utilisateur :</label><br>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required><br><br>

            <label for="email">Email :</label><br>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

            <button type="submit">Soumettre</button>
        </form>

        <!-- Affichage des erreurs -->
        <?php if (!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Ouvrir la modale
    var modal = document.getElementById("myModal");
    var openModalBtn = document.getElementById("openModalBtn");
    var closeModalBtn = document.getElementsByClassName("close")[0];

    openModalBtn.onclick = function() {
        modal.style.display = "block";
    }

    // Fermer la modale
    closeModalBtn.onclick = function() {
        modal.style.display = "none";
    }

    // Si l'utilisateur clique en dehors de la modale, elle se ferme
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Vous pouvez aussi garder la modale ouverte en cas d'erreur grâce à PHP
    <?php if (!empty($error_message)): ?>
        modal.style.display = "block";  // Garder la modale ouverte si des erreurs
    <?php endif; ?>
</script>

</body>
</html>
