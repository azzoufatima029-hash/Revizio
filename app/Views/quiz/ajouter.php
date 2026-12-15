<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Révizio - Créer un quiz</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/forms.css') ?>">
</head>
<body class="bg-light">
    <main class="container mt-5 mb-5 quiz-container">
        <h1 class="h2 mb-4">Créer un quiz</h1>

        <?php if (session()->getFlashdata('erreurQuiz')): ?>
            <!-- Message d'erreur propre au formulaire : aucune question valide n'a été envoyée. -->
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('erreurQuiz')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('erreur')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('erreur')) ?></div>
        <?php endif; ?>

        <?php if (isset($validation)): ?>
            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
        <?php endif; ?>

        <!-- Le formulaire envoie les données à la route /quiz/ajouter. -->
        <!-- Les questions utilisent des tableaux indexés pour regrouper chaque énoncé, ses réponses et sa bonne réponse. -->
        <?= form_open('quiz/ajouter') ?>
            <div class="mb-3">
                <label class="form-label" for="titre_quiz">Titre du quiz</label>
                <input type="text" name="titre_quiz" id="titre_quiz" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label" for="cours_id">Cours associé</label>
                <select name="cours_id" id="cours_id" class="form-select" required>
                    <option value="">Choisir un cours</option>
                    <?php foreach ($cours as $c): ?>
                        <option value="<?= esc($c['id']) ?>"><?= esc($c['titre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h4 mb-0">Questions du quiz</h2>
                <button type="button" class="btn btn-outline-primary" id="ajouter-question">
                    Ajouter une question
                </button>
            </div>

            <div id="liste-questions">
                <!-- La première question est affichée immédiatement. -->
                <section class="card p-3 mb-3 question-card" data-index="0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h5 mb-0">Question 1</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger supprimer-question">
                            Supprimer
                        </button>
                    </div>
                    <label class="form-label" for="question-0">Énoncé</label>
                    <input type="text" id="question-0" name="questions[0]" class="form-control mb-3" required>

                    <p class="form-label mb-2">Réponses (cochez la bonne réponse)</p>
                    <!-- Le bouton radio indique l'index de la réponse correcte pour cette question. -->
                    <?php for ($reponse = 0; $reponse < 3; $reponse++): ?>
                        <div class="input-group input-group-sm mb-2">
                            <div class="input-group-text">
                                <input type="radio" name="correct[0]" value="<?= $reponse ?>"
                                       aria-label="Définir cette réponse comme correcte" <?= $reponse === 0 ? 'required' : '' ?>>
                            </div>
                            <input type="text" name="reponses[0][]" class="form-control"
                                   placeholder="Réponse <?= $reponse + 1 ?>" <?= $reponse < 2 ? 'required' : '' ?>>
                        </div>
                    <?php endfor; ?>
                </section>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Enregistrer le quiz et ses questions
            </button>
        <?= form_close() ?>
    </main>

    <!-- Modèle HTML cloné par JavaScript pour permettre d'ajouter autant de questions que souhaité. -->
    <template id="modele-question">
        <section class="card p-3 mb-3 question-card" data-index="__INDEX__">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 class="h5 mb-0">Question __NUMERO__</h3>
                <button type="button" class="btn btn-sm btn-outline-danger supprimer-question">
                    Supprimer
                </button>
            </div>
            <label class="form-label" for="question-__INDEX__">Énoncé</label>
            <input type="text" id="question-__INDEX__" name="questions[__INDEX__]" class="form-control mb-3" required>

            <p class="form-label mb-2">Réponses (cochez la bonne réponse)</p>
            <!-- Le bouton radio indique l'index de la réponse correcte pour cette question. -->
            <div class="input-group input-group-sm mb-2">
                <div class="input-group-text">
                    <input type="radio" name="correct[__INDEX__]" value="0" required
                           aria-label="Définir la réponse 1 comme correcte">
                </div>
                <input type="text" name="reponses[__INDEX__][]" class="form-control" placeholder="Réponse 1" required>
            </div>
            <div class="input-group input-group-sm mb-2">
                <div class="input-group-text">
                    <input type="radio" name="correct[__INDEX__]" value="1"
                           aria-label="Définir la réponse 2 comme correcte">
                </div>
                <input type="text" name="reponses[__INDEX__][]" class="form-control" placeholder="Réponse 2" required>
            </div>
            <div class="input-group input-group-sm">
                <div class="input-group-text">
                    <input type="radio" name="correct[__INDEX__]" value="2"
                           aria-label="Définir la réponse 3 comme correcte">
                </div>
                <input type="text" name="reponses[__INDEX__][]" class="form-control" placeholder="Réponse 3">
            </div>
        </section>
    </template>

    <script>
        // Chaque question reçoit un index unique pour relier son énoncé à ses réponses.
        let prochainIndex = 1;
        const listeQuestions = document.getElementById('liste-questions');
        const modeleQuestion = document.getElementById('modele-question');

        // Ajoute une question à partir du modèle HTML.
        document.getElementById('ajouter-question').addEventListener('click', function () {
            const numeroQuestion = listeQuestions.querySelectorAll('.question-card').length + 1;
            const htmlQuestion = modeleQuestion.innerHTML
                .split('__INDEX__').join(String(prochainIndex))
                .split('__NUMERO__').join(String(numeroQuestion));

            listeQuestions.insertAdjacentHTML('beforeend', htmlQuestion);
            prochainIndex++;
        });

        // Supprime la question sélectionnée, sans toucher aux autres.
        listeQuestions.addEventListener('click', function (event) {
            if (event.target.classList.contains('supprimer-question')) {
                event.target.closest('.question-card').remove();
            }
        });
    </script>
</body>
</html>
