<?php
require_once __DIR__ . '/config/database.php';
session_start();
if(!isset($_SESSION['user_id']))
    {
        header("location: auth/login.php");
        exit;
    }
    $id = $_SESSION['user_id'];
    $stm = $pdo->prepare('SELECT id,name,description FROM categories WHERE user_id = :user_id');
    $stm->execute(['user_id' => $_SESSION['user_id']]);
    $categories = $stm->fetchAll(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        if(isset($_POST['delete_id']) && filter_var($_POST['delete_id'],FILTER_VALIDATE_INT) && $_POST['delete_id'] > 0)
            {
                $stm = $pdo-> prepare('DELETE FROM categories WHERE id=:delete_id AND user_id=:user_id');
                $stm->execute([
                    'delete_id' => $_POST['delete_id'],
                    'user_id' => $_SESSION['user_id']
                ]);
                header("location: categories.php");
                exit;
            }
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if(!empty($name) && strlen($name) <= 65)
            {
                try{
                    if(!isset($_POST['category_id']))
                        {
                            $stm = $pdo->prepare("INSERT INTO categories (name,description,user_id) VALUES(:name,:description,:user_id)");
                            $stm->execute(['name'=>$name,
                            'description' => $description,
                            'user_id' => $_SESSION['user_id'],
                            ]);
                        }
                        else if(filter_var($_POST['category_id'], FILTER_VALIDATE_INT)&& $_POST['category_id'] > 0)
                            {
                                $stm = $pdo->prepare("UPDATE categories SET name = :name, description = :description WHERE id=:id AND user_id=:user_id");
                                $stm->execute(['name'=>$name,
                                'description' => $description,
                                'user_id' => $_SESSION['user_id'],
                                'id' =>$_POST['category_id']
                                ]);
                            }
                    header("location: categories.php");
                    exit;
                }
                catch(PDOException $e)
                {
                    if($e->errorInfo[1] == 1062)
                        {
                            echo "cette categorie existe deja";
                        }
                        else
                            {
                                echo "une erreur est servenue";
                            }
                }
            }
    }
    $categorie = null;
    if(isset($_GET['edit']) && filter_var($_GET['edit'], FILTER_VALIDATE_INT) && $_GET['edit'] > 0)
        {
            $categories_id = $_GET['edit'];
            $stm = $pdo->prepare("SELECT id,name,description FROM categories WHERE id = :categories_id AND user_id = :user_id" );
            $stm ->execute([
                'categories_id'=>$categories_id,
                'user_id' => $_SESSION['user_id']
            ]);
            $categorie  = $stm->fetch(PDO::FETCH_ASSOC);
            if($categorie === false)
                {
                    header('location: categories.php');
                    exit;
                }
        }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - Money Tracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-violet-50 p-6">

    <main class="max-w-3xl mx-auto">

        <a href="dashboard.php"
           class="text-violet-600 hover:underline">
            ← Retour au tableau de bord
        </a>

        <div class="bg-white rounded-3xl shadow-lg p-8 mt-6">

            <h1 class="text-2xl font-bold text-gray-900">
                <?php if($categorie == null) {?>
                Ajouter une catégorie
                <?php } else { ?>
                Modifier une categorie
                <?php } ?>
            </h1>

            <p class="text-gray-500 text-sm mt-2 mb-6">
                Organisez vos revenus et vos dépenses.
            </p>

            <form action="categories.php" method="POST" class="space-y-5">
                <?php if (isset($categorie)) { ?>
                    <input type="hidden" name="category_id"
                        value="<?= (int) $categorie['id'] ?>">
                <?php } ?>
                <div>
                    <label for="name"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Nom de la catégorie
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Exemple : Transport"
                        maxlength="65"
                        required
                        class="w-full px-4 py-3 border border-gray-200
                               rounded-xl outline-none focus:border-violet-500
                               focus:ring-4 focus:ring-violet-100 transition"
                        <?php if($categorie){?>
                        value = "<?php echo htmlspecialchars($categorie['name']) ?>"
                        <?php } ?>
                        >
                        

                </div>

                <div>
                    <label for="description"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Description (facultative)
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Description de la catégorie..."
                        class="w-full px-4 py-3 border border-gray-200
                               rounded-xl outline-none focus:border-violet-500
                               focus:ring-4 focus:ring-violet-100 transition"
                    >
                    <?php if(isset($categorie)){ echo htmlspecialchars($categorie['description']) ?? '';}?>
                    </textarea>
                </div>

                <button type="submit"
                        class="w-full bg-violet-600 hover:bg-violet-700
                               text-white font-semibold py-3 rounded-xl
                               transition cursor-pointer">
                    <?php
                    if (isset($categorie)) {
                        echo "Modifier la catégorie";
                    } else {
                        echo "+ Ajouter la catégorie";
                    }
                    ?>
                </button>

            </form>
        </div>
        <div class="bg-white rounded-3xl shadow-lg p-8 mt-8">

            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                Mes catégories
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-violet-50 text-violet-700">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        <?php foreach($categories as $categorie) {?>

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-4 py-4 font-medium text-gray-900">
                                <?php echo htmlspecialchars($categorie['name']); ?>
                            </td>

                            <td class="px-4 py-4 text-gray-500">
                                <?php echo htmlspecialchars($categorie['description']); ?>
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex gap-3">

                                    <a href="categories.php?edit=<?= (int) $categorie['id'] ?>"
                                    class="bg-violet-100 text-violet-700 px-4 py-2
                                            rounded-lg hover:bg-violet-200 cursor-pointer">
                                        Modifier
                                    </a>

                            <form method="POST" action="categories.php"
                            onsubmit="return confirm('Confirmer la suppression ?')">

                            <input type="hidden" name="delete_id"
                                value="<?= (int) $categorie['id'] ?>">

                            <button type="submit"
                                class="bg-red-100 text-red-600 px-4 py-2
                                    rounded-lg hover:bg-red-200 cursor-pointer">
                                Supprimer
                            </button>

                            </form>

                            </div>
                            </td>

                        </tr>

                        <?php }?>

                    </tbody>

                </table>
            </div>
        </div>

    </main>

</body>
</html>