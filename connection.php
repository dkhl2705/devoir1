<?php
session_start();
require 'connect.php'; // connexion à la base avec PDO

if (isset($_POST['login'])) {
    $nom = trim($_POST['Nom']);
    $prenom = trim($_POST['Prenom']);
    $email = trim($_POST['Email']);
    $mdp = $_POST['mdp'];

    // Récupération de l'utilisateur dans la base
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Vérification du mot de passe
        if (password_verify($mdp, $user['mdp']) && $user['nom'] === $nom && $user['prenom'] === $prenom) {
            // Création de la session
            $_SESSION['user'] = [
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            // Redirection selon le rôle
            if ($user['role'] === 'vendeur') {
                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: accueil.php");
                exit;
            }
        } else {
            $error = "Nom, prénom ou mot de passe incorrect.";
        }
    } else {
        $error = "Aucun compte trouvé avec cet email.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se connecter - FAB Shopping</title>
    <link rel="stylesheet" href="inscription.css">
</head>
<body>
    <header class="header">
        <h1>FAB <span style="color: blue;">Shopping</span></h1>
    </header>

    <section>
        <div class="first-div">
            <h1>Se Connecter</h1>
            <p>Bienvenue, connectez-vous à votre compte.</p>
            <br>

            <?php if(isset($error)): ?>
                <p style="color:red; font-weight:bold;"><?php echo $error; ?></p>
            <?php endif; ?>

            <div class="second-div">
                <div class="second-div1">
                    <form method="post">
                        <label>Nom :</label><br>
                        <input type="text" name="Nom" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Prénom :</label><br>
                        <input type="text" name="Prenom" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Email :</label><br>
                        <input type="email" name="Email" style="border: none;" required>
                        <div class="trait1"></div><br>

                        <label>Mot de Passe :</label><br>
                        <input type="password" name="mdp" style="border: none;" required>
                        <div class="trait1"></div><br><br>

                        <button class="btn1" type="submit" name="login">Se connecter</button>
                    </form>
                </div>

                <div class="second-div2">
                    <div class="trait2"></div>
                </div>

                <div class="second-div3">
                    <button class="btn2">
                        <span><img src="Image/logo8.png" alt="" width="15px" height="15px"></span>
                        <p>Continuer avec Google</p>
                    </button>
                    <br><br>
                    <button class="btn3">
                        <span><img src="Image/logo4 site - Copie.png" width="15px" height="15px" alt=""></span>
                        <p>Continuer avec Facebook</p>
                    </button>
                </div>
            </div>   
        </div>
    </section>
</body>
</html>
