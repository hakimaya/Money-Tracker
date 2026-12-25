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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-violet-50 flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-violet-100 p-8 sm:p-10">

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-violet-600 mb-6">
                Money Tracker
            </h2>

            <h1 class="text-3xl font-bold text-gray-900">
                Créer un compte
            </h1>

            <p class="text-gray-500 mt-2 text-sm">
                Commencez à gérer vos finances personnelles.
            </p>
        </div>

        <form action="register.php" method="POST" class="space-y-5">

            <div>
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom complet
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Votre nom complet"
                    autocomplete="name"
                    maxlength="100"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl
                           outline-none focus:border-violet-500
                           focus:ring-4 focus:ring-violet-100 transition"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Adresse email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@gmail.com"
                    autocomplete="email"
                    maxlength="150"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl
                           outline-none focus:border-violet-500
                           focus:ring-4 focus:ring-violet-100 transition"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Mot de passe
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    autocomplete="new-password"
                    required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl
                           outline-none focus:border-violet-500
                           focus:ring-4 focus:ring-violet-100 transition"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-violet-600 hover:bg-violet-700
                       text-white font-semibold py-3 rounded-xl
                       transition duration-300 cursor-pointer">
                S'inscrire
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-7">
            Vous avez déjà un compte ?
            <a href="login.php"
               class="text-violet-600 font-semibold hover:underline">
                Se connecter
            </a>
        </p>

    </div>

</body>
</html>

