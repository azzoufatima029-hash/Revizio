<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Révizio - Mes cours</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary px-4">
        <a class="navbar-brand" href="<?= site_url('tableau-de-bord') ?>">Révizio - Espace enseignant</a>
        <div class="d-flex gap-2">
            <a href="<?= site_url('quiz/ajouter') ?>" class="btn btn-outline-light btn-sm">Créer un quiz</a>
            <a href="<?= site_url('deconnexion') ?>" class="btn btn-outline-light btn-sm">Se déconnecter</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="<?= site_url('tableau-de-bord') ?>" class="text-decoration-none">&larr; Tableau de bord</a>
                <h1 class="h2 mt-2 mb-0">Mes cours enregistrés</h1>
            </div>
            <a href="<?= site_url('cours/ajouter') ?>" class="btn btn-primary">Ajouter un cours</a>
        </div>

        <?php if (session()->getFlashdata('succes')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('succes')) ?></div>
        <?php endif; ?>

        <?php if (empty($cours)): ?>
            <div class="alert alert-info">
                Vous n'avez pas encore déposé de cours.
                <a href="<?= site_url('cours/ajouter') ?>">Ajouter votre premier cours</a>.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($cours as $coursItem): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <span class="badge text-bg-secondary mb-2"><?= esc($coursItem['matiere']) ?></span>
                                <h2 class="h5 card-title"><?= esc($coursItem['titre']) ?></h2>
                                <p class="card-text"><?= esc($coursItem['description'] ?? '') ?></p>
                                <p class="small text-muted mb-3">
                                    Ajouté le <?= esc(date('d/m/Y', strtotime($coursItem['date_ajout']))) ?>
                                </p>
                                <!-- La route utilise l'identifiant du cours et vérifie le propriétaire. -->
                                <a class="btn btn-outline-primary"
                                   href="<?= site_url('cours/' . (int) $coursItem['id'] . '/video') ?>"
                                   target="_blank" rel="noopener">
                                    Lire la vidéo
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
