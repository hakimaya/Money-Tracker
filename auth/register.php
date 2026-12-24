<?php
require_once __DIR__ . '/../config/database.php';
if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $fullname = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if(empty($fullname) || empty($email) || empty($password))
            {
                echo "veuillez inserer les trois champs demander";
            }
        else
            {
                if(filter_var($email,FILTER_VALIDATE_EMAIL))
                    {
                        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                        $data = [
                            'full_name' => $fullname,
                            'email' => $email,
                            'password_hash' => $passwordHash
                        ];
                        try
                        {
                            $stm = $pdo->prepare("INSERT INTO users (full_name,email,password_hash) VALUES(:full_name,:email,:password_hash)");
                            $stm->execute($data);
                            echo "inscription reussite";
                        }
                        catch(PDOException $e)
                        {
                            echo "email deja existent";
                        }
                        
                    }
                    else {
                        echo "entrer un email valide";
                    }
                
            }
    }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Money Tracker</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <form action="register.php" method="POST">

        <label for="full_name">Nom complet</label>
        <input type="text" id="full_name" name="full_name" required>

        <br><br>

        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">S'inscrire</button>

    </form>

</body>
</html>

