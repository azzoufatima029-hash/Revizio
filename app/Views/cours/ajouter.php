<!DOCTYPE html>
<!-- Définit le document HTML en français pour les navigateurs. -->
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <title>Révizio - Ajouter un cours</title>
    <!-- Charge Bootstrap pour utiliser ses classes de mise en forme. -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/forms.css') ?>">
</head>
<body class="bg-light">
    <!-- Barre de navigation principale de la page. -->
    <nav class="navbar navbar-dark bg-primary px-4">
        <!-- Affiche le nom de l'application dans la barre. -->
        <span class="navbar-brand mb-0 h1">Révizio</span>
        <!-- Crée un lien vers la route de déconnexion. -->
        <a href="<?= site_url('deconnexion') ?>" class="btn btn-outline-light btn-sm">Se déconnecter</a>
    </nav>

    <!-- Conteneur Bootstrap centrant et espacant le formulaire. -->
    <div class="container mt-5 form-container">
        <h2 class="mb-4">Ajouter une vidéo de cours</h2>

<!-- Affiche les messages flash de succès ou d'erreur après la soumission du formulaire. -->
        <?php if (session()->getFlashdata('succes')): ?>
            <!-- Affiche un message de réussite temporaire après l'ajout du cours. -->
            <div class="alert alert-success"><?= esc(session()->getFlashdata('succes')) ?></div>
        <?php endif; ?>

        <?php if (session()->has('errors') || validation_list_errors()): ?>
            <!-- Affiche les erreurs de validation sous forme de liste. -->
            <div class="alert alert-danger"><?= validation_list_errors() ?></div>
        <?php endif; ?>

        <!-- form_open_multipart permet l'envoi des données texte et du fichier vidéo. -->
        <?= form_open_multipart('cours/ajouter') ?>
            <!-- Groupe Bootstrap contenant le champ du titre. -->
            <div class="mb-3">
                <!-- Étiquette associée au champ titre pour améliorer l'accessibilité. -->
                <label class="form-label" for="titre">Titre du cours</label>
                <!-- Champ texte ; old() conserve sa valeur après une erreur de validation. -->
                <input type="text" name="titre" id="titre" class="form-control" value="<?= esc(old('titre')) ?>">
            </div>

            <!-- Groupe Bootstrap contenant la sélection de la matière. -->
            <div class="mb-3">
                <!-- Étiquette associée à la liste déroulante matière. -->
                <label class="form-label" for="matiere">Matière</label>
                <!-- Liste permettant au professeur de choisir une matière existante. -->
                <select name="matiere" id="matiere" class="form-select">
                    <!-- Option vide servant de valeur initiale. -->
                    <option value="">Choisir une matière</option>
                    <!-- Parcourt les matières reçues par le contrôleur. -->
                    <?php foreach ($matieres as $matiere): ?>
                        <!-- Envoie l'identifiant en value et conserve le choix après erreur. -->
                        <option value="<?= esc($matiere['id']) ?>" <?= old('matiere') === $matiere['id'] ? 'selected' : '' ?>>
                            <!-- Affiche le nom lisible de la matière à l'utilisateur. -->
                            <?= esc($matiere['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Groupe Bootstrap contenant la description du cours. -->
            <div class="mb-3">
                <!-- Étiquette indiquant la limite maximale de la description. -->
                <label class="form-label" for="description">Description (50 caractères maximum)</label>
                <!-- Champ texte limité à 50 caractères et conservant sa valeur saisie. -->
                <input type="text" name="description" id="description" class="form-control" maxlength="50" value="<?= esc(old('description')) ?>">
            </div>

            <!-- Groupe Bootstrap contenant le fichier vidéo. -->
            <div class="mb-3">
                <!-- Étiquette indiquant les formats attendus et la taille maximale. -->
                <label class="form-label" for="video">Vidéo (mp4 ou webm, 50 Mo maximum)</label>
                <!--
                    La propriété accept est seulement une aide pour filtrer les fichiers proposés.
                    Le navigateur ne garantit pas la sécurité : elle est vérifiée côté serveur
                    avec ext_in et mime_in sur les informations détectées par le serveur.
                -->
                <!-- Champ obligatoire permettant de sélectionner une vidéo depuis l'appareil. -->
                <input type="file" name="video" id="video" class="form-control"
                       accept="video/mp4,video/webm" required>
            </div>

            <!-- Bouton affiché sur toute la largeur pour envoyer le formulaire. -->
            <button type="submit" class="btn btn-primary w-100">Ajouter le cours</button>
        <!-- Ferme le formulaire HTML généré par CodeIgniter. -->
        <?= form_close() ?>
    </div>
</body>
</html>