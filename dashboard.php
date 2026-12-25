<?php
session_start();
if(!isset($_SESSION['user_id']))
    {
        header('location: auth/login.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Money Tracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-violet-50 text-gray-900">

    <!-- Navigation -->
    <header class="bg-white border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap
                    items-center justify-between gap-4">

            <h1 class="text-2xl font-bold text-violet-600">
                Money Tracker
            </h1>

            <div class="flex items-center gap-6 text-sm font-medium">
                <a href="dashboard.php" class="text-violet-600">
                    Dashboard
                </a>

                <form action="auth/logout.php" method="POST">
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl">
                        Se déconnecter
                    </button>
                </form>
            </div>

        </nav>
    </header>

    <main class="max-w-7xl mx-auto p-6 lg:p-10">

        <!-- Bienvenue -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold">Tableau de bord</h2>
            <p class="text-gray-500 mt-2">
                Retrouvez une vue globale de vos finances.
            </p>
        </div>

        <!-- Statistiques globales -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-violet-600 text-white rounded-2xl p-6 shadow-sm">
                <p class="text-violet-200">Solde actuel</p>
                <h3 class="text-3xl font-bold mt-3">— DH</h3>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <p class="text-gray-500">Total des revenus</p>
                <h3 class="text-3xl font-bold text-emerald-600 mt-3">
                    — DH
                </h3>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <p class="text-gray-500">Total des dépenses</p>
                <h3 class="text-3xl font-bold text-red-500 mt-3">
                    — DH
                </h3>
            </div>

        </section>

        <!-- Statistiques mensuelles -->
        <section class="mt-8">

            <h2 class="text-xl font-bold mb-4">Ce mois-ci</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <p class="text-gray-500">Revenus du mois</p>
                    <h3 class="text-2xl font-bold text-emerald-600 mt-2">
                        — DH
                    </h3>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <p class="text-gray-500">Dépenses du mois</p>
                    <h3 class="text-2xl font-bold text-red-500 mt-2">
                        — DH
                    </h3>
                </div>

            </div>

        </section>

        <!-- Transactions -->
        <section class="mt-8 bg-white rounded-2xl shadow-sm p-6">

            <h2 class="text-xl font-bold mb-6">
                Dernières transactions
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-violet-50 text-gray-600">
                        <tr>
                            <th class="p-4">Description</th>
                            <th class="p-4">Catégorie</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Montant</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-400">
                                Vos transactions apparaîtront ici.
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </section>

    </main>

</body>
</html>