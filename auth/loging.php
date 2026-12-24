<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Money Tracker</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <form action="loging.php" method="POST">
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