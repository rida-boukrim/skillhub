<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

if (!is_array($errors)) {
    $errors = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une formation | SkillHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 " >

    <!-- Navbar -->
    <header class="border-b border-slate-200 bg-white">

        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-10">

            <a href="index.php" class="text-2xl font-extrabold text-slate-900">
                Skill<span class="text-indigo-600">Hub</span>
            </a>

            <a href="index.php"
               class="text-sm font-semibold text-indigo-600 transition hover:text-indigo-800">
                ← Retour au catalogue
            </a>

        </nav>

    </header>


    <!-- Main -->
    <main class="mx-auto max-w-5xl px-5 py-12">

        <!-- Heading -->
        <div class="mb-8">

            <span class="text-xs font-bold tracking-widest text-indigo-600">
                GESTION DES FORMATIONS
            </span>

            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                Ajouter une formation
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Remplissez les informations ci-dessous pour créer une nouvelle formation.
            </p>

        </div>

        <?php if (!empty($errors)): ?>
            <div role="alert"
                 class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Veuillez corriger les erreurs suivantes :</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form -->

        <form action="ajouter.php" method="POST"
        onsubmit="return confirm('vous voulez ajouter ce formatione ?');"
              class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                <!-- Titre -->
                <div>
                    <label for="titre" class="mb-2 block text-sm font-semibold text-slate-700">
                        Titre de la formation *
                    </label>

                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        placeholder="Ex: Développement Web"
                        
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                </div>


                <!-- Formateur -->
                <div>
                    <label for="formateur" class="mb-2 block text-sm font-semibold text-slate-700">
                        Formateur *
                    </label>

                    <input
                        type="text"
                        id="formateur"
                        name="formateur"
                        placeholder="Nom du formateur"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                </div>


                <!-- Categorie -->
                <div>
                    <label for="categorie" class="mb-2 block text-sm font-semibold text-slate-700">
                        Catégorie *
                    </label>

                    <select
                        id="categorie"
                        name="categorie"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                        <option value="">Choisir une catégorie</option>
                        <option value="Developpement Web">Développement Web</option>
                        <option value="Design">Design</option>
                        <option value="Marketing Digital">Marketing Digital</option>
                        <option value="Data">Data</option>
                        <option value="Management">Management</option>
                    </select>
                </div>


                <!-- Niveau -->
                <div>
                    <label for="niveau" class="mb-2 block text-sm font-semibold text-slate-700">
                        Niveau *
                    </label>

                    <select
                        id="niveau"
                        name="niveau"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                        <option value="">Choisir un niveau</option>
                        <option value="Debutant">Débutant</option>
                        <option value="Intermediaire">Intermédiaire</option>
                        <option value="Avance">Avancé</option>
                    </select>
                </div>


                <!-- Duree -->
                <div>
                    <label for="duree" class="mb-2 block text-sm font-semibold text-slate-700">
                        Durée (heures) *
                    </label>

                    <input
                        type="number"
                        id="duree"
                        name="duree"
                        min="1"
                        placeholder="Ex: 40"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    >
                </div>


                <!-- Prix -->
                <div>
                    <label for="prix" class="mb-2 block text-sm font-semibold text-slate-700">
                        Prix (MAD) *
                    </label>

                    <input
                        type="number"
                        id="prix"
                        name="prix"
                        min="0"
                        step="0.01"
                        placeholder="Ex: 500"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    >
                </div>


                <!-- Date -->
                <div>
                    <label for="date_debut" class="mb-2 block text-sm font-semibold text-slate-700">
                        Date de début *
                    </label>

                    <input
                        type="date"
                        id="date_debut"
                        name="date_debut"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    >
                </div>


                <!-- Places -->
                <div>
                    <label for="place" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nombre de places *
                    </label>

                    <input
                        type="number"
                        id="place"
                        name="place"
                        min="1"
                        placeholder="Ex: 20"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    >
                </div>


                <!-- Statut -->
                <div class="md:col-span-2">
                    <label for="statut" class="mb-2 block text-sm font-semibold text-slate-700">
                        Statut *
                    </label>

                    <select
                        id="statut"
                        name="statut"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    >
                        <option value="">Choisir un statut</option>
                        <option value="Disponible">Disponible</option>
                        <option value="Complet">Complet</option>
                        <option value="Annule">Annulé</option>
                    </select>
                </div>


                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="descriptione" class="mb-2 block text-sm font-semibold text-slate-700">
                        Description *
                    </label>

                    <textarea
                        id="descriptione"
                        name="descriptione"
                        rows="5"
                        placeholder="Décrivez le contenu de la formation..."
                        required
                        class="w-full resize-y rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    ></textarea>
                </div>


                <!-- Image -->
                <div class="md:col-span-2">
                    <label for="imagee" class="mb-2 block text-sm font-semibold text-slate-700">
                        URL de l'image *
                    </label>

                    <input
                        type="url"
                        id="imagee"
                        name="imagee"
                        placeholder="https://example.com/image.jpg"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500"
                    >
                </div>

            </div>


            <!-- Buttons -->
            <div class="mt-9 flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-6 sm:flex-row">

                <a
                    href="index.php"
                    class="rounded-lg bg-slate-100 px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-200"
                >
                    Annuler
                </a>

                <button
                
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200"
                >
                    Enregistrer la formation →
                </button>

            </div>

        </form>

    </main>

</body>
</html>
