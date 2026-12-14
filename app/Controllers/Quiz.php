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
        if ($this->request->is('post')) {
            $coursId = $this->request->getPost('cours_id');
            $cours = $coursModel->find($coursId);

            if (! $cours) {
                return redirect()->back()->withInput()->with('erreur', 'Le cours sélectionné est invalide.');
            }

            $regles = [
                'titre_quiz' => 'required|min_length[3]|max_length[150]',
                'cours_id'   => 'required',
                'questions'  => 'required',
            ];

            // 4. Affiche à nouveau le formulaire si une règle de validation échoue.
            if (! $this->validate($regles)) {
                $data['validation'] = $this->validator;
                $data['cours'] = $coursModel->findAll();
                return view('quiz/ajouter', $data);
            }

            // 5. Enregistre d'abord le quiz dans la table quiz.
            $quizId = $quizModel->insert([
                'titre' => $this->request->getPost('titre_quiz'),
                'id_1'  => $coursId,
                'id_2'  => $cours['id_2'] ?? null,
            ]);

            if ($quizId) {
                // 6. Récupère les questions, les réponses et les bonnes réponses envoyées.
                $questions = $this->request->getPost('questions');
                $toutesReponses = $this->request->getPost('reponses');
                $bonnesReponses = $this->request->getPost('correct');

                // Parcourt chaque question saisie.
                if (! empty($questions)) {
                    foreach ($questions as $qIndex => $enonceQuestion) {
                        if (! empty($enonceQuestion)) {
                            // 7. Enregistre une question liée au quiz créé.
                            $questionId = $questionModel->insert([
                                'enonce' => $enonceQuestion,
                                'id_1'   => $quizId,
                            ]);

                            if ($questionId && isset($toutesReponses[$qIndex])) {
                                $reponsesQuestion = $toutesReponses[$qIndex];
                                $bonneReponseIndex = $bonnesReponses[$qIndex] ?? 0;

                                // Parcourt les réponses proposées pour cette question.
                                foreach ($reponsesQuestion as $rIndex => $texteReponse) {
                                    if (! empty($texteReponse)) {
                                        // 8. Enregistre chaque réponse et indique si elle est correcte.
                                        $reponseModel->insert([
                                            'texte'       => $texteReponse,
                                            'est_correct' => ($rIndex == $bonneReponseIndex) ? 1 : 0,
                                            'id_1'        => $questionId,
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }

                return redirect()->to('/cours')->with('succes', 'Le quiz et ses questions ont bien été enregistrés !');
            }
        }

        $data['cours'] = $coursModel->findAll();
        return view('quiz/ajouter', $data);
    }
}