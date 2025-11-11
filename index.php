<?php
session_start();
require 'connect.php'; // Assure-toi que ce fichier contient la connexion PDO à ta base

// Vérifie si le formulaire d'inscription est soumis
if (isset($_POST['inscrire'])) {
    $nom = trim($_POST['Nom']);
    $prenom = trim($_POST['Prenom']);
    $email = trim($_POST['Email']);
    $mdp = $_POST['mdp'];
    $role = $_POST['role']; // 'user' ou 'vendeur'

    // Vérifie si l'email existe déjà
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->rowCount() > 0) {
        $error = "Cet email est déjà utilisé.";
    } else {
        // Hash du mot de passe
        $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);

        // Insertion dans la base de données
        $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, mdp, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nom, $prenom, $email, $hashedPassword, $role])) {
            $_SESSION['user'] = [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'role' => $role
            ];

            // Redirection selon rôle
            if ($role === 'vendeur') {
                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: accueil.php");
                exit;
            }
        } else {
            $error = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - FAB Shopping</title>
    <link rel="stylesheet" href="inscription.css">
</head>
<body>
    <header class="header">
        <h1>FAB <span style="color: blue;">Shopping</span></h1>
    </header>

    <section>
        <div class="first-div">
            <h1>S'inscrire</h1>
            <p class="first-paragraphe">
                Vous avez déjà un compte ? 
                <a href="connection.php"><span style="color: blue;">Se Connecter</span></a>
            </p>

            <?php if(isset($error)) : ?>
                <p style="color:red; font-weight:bold;"><?php echo $error; ?></p>
            <?php endif; ?>

            <div class="second-div">
                <div class="second-div1">
                    <form method="post">
                        <label>Nom:</label><br>
                        <input type="text" name="Nom" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Prénom:</label><br>
                        <input type="text" name="Prenom" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Email:</label><br>
                        <input type="email" name="Email" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Mot de Passe:</label><br>
                        <input type="password" name="mdp" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Rôle :</label><br>
                        <select name="role" class="select-role" required>
                            <option value="user">Client</option>
                            <option value="vendeur">Vendeur</option>
                        </select>
                        <div class="trait1"></div><br><br>

                        <button class="btn1" type="submit" name="inscrire">S'inscrire</button>
                    </form>
                </div>

                <div class="second-div2">
                    <div class="trait2"></div>
                </div>

                <div class="second-div3">
                    <form action="google_auth.php" method="post">
                        <button class="btn2" type="submit">
                            <span><img src="Image/logo8.png" alt="" width="15px" height="15px"></span>
                            <p>Continuer avec Google</p>
                        </button>
                    </form>

                    <br><br>

                    <form action="facebook_auth.php" method="post">
                        <button class="btn3" type="submit">
                            <span><img src="Image/logo4 site - Copie.png" width="15px" height="15px" alt=""></span>
                            <p>Continuer avec Facebook</p>
                        </button>
                    </form>
                </div>
            </div>   
        </div>
    </section>
</body>
</html>
