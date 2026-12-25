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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-violet-50 flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-violet-100 p-8 sm:p-10">

        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-violet-600 mb-6">
                Money Tracker
            </h2>

            <h1 class="text-3xl font-bold text-gray-900">
                Bon retour !
            </h1>

            <p class="text-gray-500 mt-2 text-sm">
                Connectez-vous pour gérer vos finances.
            </p>
        </div>

        <form action="login.php" method="POST" class="space-y-5">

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
                    autocomplete="current-password"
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
                Se connecter
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-7">
            Vous n'avez pas de compte ?
            <a href="register.php"
               class="text-violet-600 font-semibold hover:underline">
                S'inscrire
            </a>
        </p>

    </div>

</body>
</html>