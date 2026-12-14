<?php

namespace App\Controllers;

use App\Models\Eloquent\Cours;
use App\Models\Eloquent\Createur;
use App\Models\Eloquent\Matiere;
use App\Models\Eloquent\Quiz;
use App\Models\Eloquent\Reponse;
use CodeIgniter\HTTP\ResponseInterface;

class Api extends BaseController
{
    /**
     * Phase 1 WS : Récupère le catalogue pour un utilisateur passé en paramètre (sans auth).
     * Exemple d'appel : GET /api/catalogue/1
     */
    public function catalogue($userId = null): ResponseInterface
    {
        // Vérifie que l'identifiant utilisateur est bien fourni dans l'URL
        if (empty($userId)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Le paramètre user_id est obligatoire.',
            ]);
        }

        // Recherche l'utilisateur test dans la table createur via Eloquent
        $user = Createur::select('id', 'nom', 'role', 'id_matiere', 'statut')->find((int) $userId);

        // Si l'utilisateur n'existe pas en base, renvoie une erreur 404 propre en JSON
        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Utilisateur introuvable.',
            ]);
        }

        // Récupère les matières et les cours disponibles et renvoie le tout au format JSON
        return $this->response->setJSON([
            'status'    => 'success',
            'user'      => $user,
            'catalogue' => [
                'matieres' => Matiere::all(),
                'cours'    => Cours::all(),
            ],
        ]);
    }

    /**
     * Récupère un quiz ainsi que ses questions et les réponses possibles.
     * Exemple d'appel : GET /api/quiz/1
     */
    public function quiz($quizId = null): ResponseInterface
    {
        // Charge le quiz + ses questions + les réponses associées grâce aux relations Eloquent
        // On filtre les colonnes des réponses pour ne pas exposer "est_correct" avant validation
        $quiz = Quiz::with(['questions.reponses' => function ($query) {
            $query->select('id', 'texte', 'id_1');
        }])->find($quizId);

        if (! $quiz) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Quiz introuvable.',
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'quiz'   => $quiz,
        ]);
    }

    /**
     * Récupère le résumé d'un cours (informations principales sans charger de vue HTML).
     * Exemple d'appel : GET /api/cours/7/resume
     */
    public function resumeCours($coursId = null): ResponseInterface
    {
        // Récupère le cours demandé avec Eloquent
        $cours = Cours::find($coursId);

        if (! $cours) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Cours introuvable.',
            ]);
        }

        // Formate uniquement les données utiles du résumé en JSON
        return $this->response->setJSON([
            'status' => 'success',
            'resume' => [
                'id'            => $cours->id,
                'titre'         => $cours->titre,
                'description'   => $cours->description,
                'fichier_video' => $cours->fichier_video,
                'date_ajout'    => $cours->date_ajout,
                'contenu_id'    => $cours->id_2,
            ],
        ]);
    }

    /**
     * Reçoit les réponses d'un utilisateur en POST (JSON), vérifie chaque réponse
     * et renvoie le score détaillé.
     * Exemple d'appel : POST /api/quiz/reponses
     * Corps attendu : {"user_id": 1, "quiz_id": 1, "reponses": [{"question_id": 1, "reponse_id": 2}]}
     */
    public function sauvegarderReponses(): ResponseInterface
    {
        // Lit le corps JSON envoyé par le client distant (Postman, curl, appli...)
        $payload = $this->request->getJSON(true);

        // Vérifie la présence des champs indispensables
        if (empty($payload['user_id']) || empty($payload['quiz_id']) || ! isset($payload['reponses']) || ! is_array($payload['reponses'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Paramètres attendus : user_id, quiz_id, reponses (tableau).',
            ]);
        }

        $score = 0;
        $total = count($payload['reponses']);
        $details = [];

        // Parcourt chaque réponse soumise et compare avec la valeur "est_correct" en base
        foreach ($payload['reponses'] as $item) {
            $questionId = $item['question_id'] ?? null;
            $reponseId  = $item['reponse_id'] ?? null;

            $rep = Reponse::find($reponseId);
            $estCorrecte = ($rep && (int) $rep->est_correct === 1);

            if ($estCorrecte) {
                $score++;
            }

            $details[] = [
                'question_id'  => $questionId,
                'reponse_id'   => $reponseId,
                'est_correcte' => $estCorrecte,
            ];
        }

        return $this->response->setJSON([
            'status'          => 'success',
            'user_id'         => (int) $payload['user_id'],
            'quiz_id'         => (int) $payload['quiz_id'],
            'score'           => $score,
            'total_questions' => $total,
            'details'         => $details,
        ]);
    }
} 