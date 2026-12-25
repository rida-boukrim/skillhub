
<?php
require_once __DIR__ . "/db.php";
$formations = get_formations($dataBaseConnection);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub | Catalogue</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-10">

            <a href="index.php" class="text-2xl font-extrabold text-slate-900">
                Skill<span class="text-indigo-600">Hub</span>
            </a>

            <a href="create.php"
               class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                + Ajouter une formation
            </a>

        </nav>
    </header>


    <!-- Main -->
    <main class="mx-auto max-w-7xl px-6 py-12 lg:px-10">

        <!-- Hero -->
        <section class="mb-12 rounded-3xl bg-indigo-600 px-8 py-12 text-white md:px-12">

            <span class="text-sm font-semibold tracking-widest text-indigo-200">
                BIENVENUE SUR SKILLHUB
            </span>

            <h1 class="mt-4 max-w-2xl text-4xl font-extrabold leading-tight md:text-5xl">
                Développez vos compétences avec les bonnes formations.
            </h1>

            <p class="mt-5 max-w-xl text-base leading-7 text-indigo-100">
                Découvrez notre catalogue de formations et trouvez le parcours qui correspond à vos objectifs.
            </p>

        </section>


        <!-- Section Title -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">
                Nos formations
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Découvrez les formations disponibles sur SkillHub.
            </p>
        </div>


        <!-- Cards -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">

<?php foreach ($formations as $info): ?>

    <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

        <img
            src="<?= htmlspecialchars($info['imagee'])  ?>"
            alt="<?= $info['titre'] ?>"
            class="h-48 w-full object-cover"
        >

        <div class="flex flex-1 flex-col p-6">

            <span class="w-fit rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                <?= htmlspecialchars($info['categorie'])  ?>
            </span>

            <h3 class="mt-4 text-xl font-bold text-slate-900">
                <?= htmlspecialchars($info['titre']) ?>
            </h3>

            <p class="mt-2 min-h-12 line-clamp-2 text-sm leading-6 text-slate-500">
                <?=  htmlspecialchars($info['descriptione']) ?>
            </p>

            <div class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-sm">
                <p><span class="text-slate-400">Formateur :</span> <?= htmlspecialchars( $info['formateur']) ?></p>
                <p><span class="text-slate-400">Niveau :</span> <?= htmlspecialchars($info['niveau'])  ?></p>
                <p><span class="text-slate-400">Durée :</span> <?= htmlspecialchars($info['duree'])  ?> heures</p>
                <p><span class="text-slate-400">Date :</span> <?= htmlspecialchars($info['date_debut'])  ?></p>
                <p><span class="text-slate-400">Places :</span> <?= htmlspecialchars($info['place'])  ?></p>
            </div>

            <div class="mt-auto">

                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-5">
                    <span class="text-xl font-extrabold text-indigo-600">
                        <?= htmlspecialchars($info['prix']) ?> MAD 
                    </span>
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        <?= htmlspecialchars($info['statut'])  ?>
                    </span>
                </div>
                

                <div class="mt-4 flex gap-2">
                    <a href="edit.php?id=<?= $info['id'] ?>"
                       class="inline-flex h-10 flex-1 items-center justify-center rounded-[10px] bg-[#8fbc8f] px-4 text-sm font-medium text-neutral-900 transition hover:bg-[#72d072]">
                        Modifier
                    </a>

                    <form method="POST" action="delete.php"
                          onsubmit="return confirm('Supprimer cette formation ?');">
                          <input type="hidden" 
                          name="id"
                          value="<?=  $info['id'] ?>"
                          
                          
                          >
                       
                        <button type="submit" aria-label="Supprimer"
                                class="inline-flex h-10 w-11 items-center justify-center rounded-[10px] border border-red-500/30 bg-red-500/15 text-red-400 transition hover:bg-red-500/25">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </article>

<?php endforeach; ?>
        </div>

    </main>

</body>
</html>
