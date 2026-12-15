<?php

namespace App\Controllers;

use App\Models\QuizModel;
use App\Models\QuestionModel;
use App\Models\ReponseModel;
use App\Models\CoursModel;

class Quiz extends BaseController
{
    // Affiche le formulaire de création d'un quiz et enregistre ses questions.
    public function ajouter($coursId = null)
    {
        // 1. Interdit l'accès aux personnes qui ne sont pas connectées.
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/connexion');
        }

        helper(['form', 'url']);

        // 2. Prépare les modèles nécessaires pour les différentes tables.
        $quizModel = new QuizModel();
        $questionModel = new QuestionModel();
        $reponseModel = new ReponseModel();
        $coursModel = new CoursModel();

        // 3. Lorsque le formulaire est envoyé, récupère le cours choisi.
        // Les champs sont organisés en tableaux : questions[index], reponses[index][] et correct[index].
        if ($this->request->is('post')) {
            $coursId = $this->request->getPost('cours_id');
            // Un professeur ne peut associer un quiz qu'à l'un de ses cours.
            $cours = $coursModel
                ->where('id', $coursId)
                ->where('id_1', session()->get('id'))
                ->first();

            if (! $cours) {
                return redirect()->back()->withInput()->with('erreur', 'Le cours sélectionné est invalide.');
            }

            $regles = [
                'titre_quiz' => 'required|min_length[3]|max_length[150]',
                'cours_id'   => 'required',
                'questions'  => 'required',
            ];

            // 4. Affiche à nouveau le formulaire si une règle de validation échoue.
            $questions = $this->request->getPost('questions');
            $toutesReponses = $this->request->getPost('reponses');
            $bonnesReponses = $this->request->getPost('correct');
            $toutesReponses = is_array($toutesReponses) ? $toutesReponses : [];
            $bonnesReponses = is_array($bonnesReponses) ? $bonnesReponses : [];
            $questionsValides = is_array($questions) && count($questions) > 0;

            // Vérifie chaque question et ses réponses côté serveur (pas seulement dans le navigateur).
            if ($questionsValides) {
                foreach ($questions as $questionIndex => $enonce) {
                    $reponsesQuestion = $toutesReponses[$questionIndex] ?? [];
                    $reponsesRemplies = is_array($reponsesQuestion)
                        ? array_filter(
                            $reponsesQuestion,
                            static fn ($reponse) => is_scalar($reponse) && trim((string) $reponse) !== ''
                        )
                        : [];
                    $bonneReponse = $bonnesReponses[$questionIndex] ?? null;
                    $bonneReponseRemplie = is_array($reponsesQuestion)
                        && is_scalar($bonneReponse)
                        && isset($reponsesQuestion[$bonneReponse])
                        && is_scalar($reponsesQuestion[$bonneReponse])
                        && trim((string) $reponsesQuestion[$bonneReponse]) !== '';

                    if (
                        ! is_scalar($enonce)
                        || trim((string) $enonce) === ''
                        || count($reponsesRemplies) < 2
                        || ! $bonneReponseRemplie
                    ) {
                        $questionsValides = false;
                        break;
                    }
                }
            }

            if (! $this->validate($regles) || ! $questionsValides) {
                $data['validation'] = $this->validator;
                if (! $questionsValides) {
                    $data['erreurQuiz'] = 'Ajoutez au moins une question, deux réponses par question et sélectionnez la bonne réponse.';
                }
                $data['cours'] = $coursModel->where('id_1', session()->get('id'))->findAll();
                return view('quiz/ajouter', $data);
            }

            // L'ordre est important : le quiz doit exister avant ses questions,
            // puis chaque question doit exister avant ses réponses.
            // 5. Enregistre d'abord le quiz dans la table quiz.
            $quizId = $quizModel->insert([
                'titre' => $this->request->getPost('titre_quiz'),
                'id_1'  => $coursId,
                'id_2'  => $cours['id_2'] ?? null,
            ]);

            if ($quizId) {
                // 6. Récupère les questions, les réponses et les bonnes réponses envoyées.
                // Parcourt chaque question saisie.
                foreach ($questions as $qIndex => $enonceQuestion) {
                    // 7. Enregistre une question liée au quiz créé.
                    $questionId = $questionModel->insert([
                        'enonce' => trim($enonceQuestion),
                        'id_1'   => $quizId,
                    ]);

                    if ($questionId && isset($toutesReponses[$qIndex])) {
                        $reponsesQuestion = $toutesReponses[$qIndex];
                        $bonneReponseIndex = $bonnesReponses[$qIndex];

                        // Parcourt les réponses proposées pour cette question.
                        foreach ($reponsesQuestion as $rIndex => $texteReponse) {
                            if (trim((string) $texteReponse) !== '') {
                                // 8. Enregistre chaque réponse et indique si elle est correcte.
                                $reponseModel->insert([
                                    'texte'       => trim($texteReponse),
                                    'est_correct' => ((string) $rIndex === (string) $bonneReponseIndex) ? 1 : 0,
                                    'id_1'        => $questionId,
                                ]);
                            }
                        }
                    }
                }

                return redirect()->to('/cours')->with('succes', 'Le quiz et ses questions ont bien été enregistrés !');
            }
        }

        // Ne propose dans le formulaire que les cours du professeur connecté.
        $data['cours'] = $coursModel->where('id_1', session()->get('id'))->findAll();
        return view('quiz/ajouter', $data);
    }
}