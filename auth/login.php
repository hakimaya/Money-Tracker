<?php
session_start();
require_once __DIR__ . "/../config/database.php";
if($_SERVER['REQUEST_METHOD'] === "POST")
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if(empty($email) || empty($password))
            {
                echo "entrez les deux champs demander";
            }
        else
            {
                $stm = $pdo->prepare("SELECT email,id,password_hash FROM users WHERE email=:email");
                $stm->execute(['email' => $email]);
                $user = $stm->fetch(PDO::FETCH_ASSOC);
                if(password_verify($password, $user['password_hash']) && $user)
                    {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['id'];
                        header("location : ../dashboard.php");
                        exit;
                    }
                else
                    {
                        echo "email ou mot de passe incorect.";
                    }
            }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Money Tracker</title>
</head>
<body>

    <h1>Se connecter</h1>

    <form action="login.php" method="POST">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>