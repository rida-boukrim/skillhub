







<?php
require_once __DIR__ . '/db.php';

$id = $_GET['id'];

$stmt = $dataBaseConnection->prepare('SELECT * FROM formations WHERE id = :formationId');
$stmt->execute(['formationId' => $id]);
$formation = $stmt->fetch();

if (!$formation) {
    http_response_code(404);
    exit('Formation introuvable.');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une formation - SkillHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen py-10 px-4">

    <main class="max-w-3xl mx-auto">

        <!-- Header -->
        <div class="mb-6">
            <p class="text-xs font-bold tracking-wider text-indigo-600 uppercase mb-2">
                Gestion des formations
            </p>

            <h1 class="text-2xl font-bold text-slate-900">
                Modifier une formation
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Modifiez les informations de votre formation ci-dessous.
            </p>
        </div>

        <!-- Formulaire -->
        <form action="modifier.php" method="POST"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 md:p-8">

            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Titre de la formation *
                    </label>
                    <input type="text" name="titre"
                        value="<?= $formation['titre'] ?>"
                        placeholder="Ex: Développement Web"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Formateur -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Formateur *
                    </label>
                    <input type="text" name="formateur"
                        value="<?= $formation['formateur'] ?>"
                        placeholder="Nom du formateur"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Catégorie -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Catégorie *
                    </label>
                    <select name="categorie"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="Developpement Web" <?= $formation['categorie'] === 'Developpement Web' ? 'selected' : '' ?>>Développement Web</option>
                        <option value="Design" <?= $formation['categorie'] === 'Design' ? 'selected' : '' ?>>Design</option>
                        <option value="Marketing Digital" <?= $formation['categorie'] === 'Marketing Digital' ? 'selected' : '' ?>>Marketing Digital</option>
                        <option value="Data" <?= $formation['categorie'] === 'Data' ? 'selected' : '' ?>>Data</option>
                        <option value="Management" <?= $formation['categorie'] === 'Management' ? 'selected' : '' ?>>Management</option>
                    </select>
                </div>

                <!-- Niveau -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Niveau *
                    </label>
                    <select name="niveau"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="Debutant" <?= $formation['niveau'] === 'Debutant' ? 'selected' : '' ?>>Débutant</option>
                        <option value="Intermediaire" <?= $formation['niveau'] === 'Intermediaire' ? 'selected' : '' ?>>Intermédiaire</option>
                        <option value="Avance" <?= $formation['niveau'] === 'Avance' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </div>

                <!-- Durée -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Durée (heures) *
                    </label>
                    <input type="number" name="duree"
                        value="<?= $formation['duree'] ?>"
                        min="1"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Prix -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Prix (MAD) *
                    </label>
                    <input type="number" name="prix"
                        value="<?= $formation['prix'] ?>"
                        min="0"
                        step="0.01"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Date de début *
                    </label>
                    <input type="date" name="date_debut"
                        value="<?= $formation['date_debut'] ?>"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Places -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Nombre de places *
                    </label>
                    <input type="number" name="place"
                        value="<?= $formation['place'] ?>"
                        min="0"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Statut -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Statut *
                    </label>
                    <select name="statut"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500">
                        <option value="Disponible" <?= $formation['statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="Complet" <?= $formation['statut'] === 'Complet' ? 'selected' : '' ?>>Complet</option>
                        <option value="Annule" <?= $formation['statut'] === 'Annule' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Description *
                    </label>
                    <textarea name="descriptione" rows="4"
                        placeholder="Décrivez le contenu de la formation..."
                        class="w-full border border-slate-300 rounded-lg px-3 py-3 text-sm resize-y focus:ring-2 focus:ring-indigo-500"><?= $formation['descriptione'] ?></textarea>
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        URL de l'image *
                    </label>
                    <input type="url" name="imagee"
                        value="<?= $formation['imagee'] ?>"
                        placeholder="https://example.com/image.jpg"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 border-t border-slate-100 mt-6 pt-5">

                <a href="index.php"
                    class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                    Annuler
                </a>

                <button type="submit"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">
                    Enregistrer les modifications →
                </button>

            </div>

        </form>

    </main>

</body>
</html>
