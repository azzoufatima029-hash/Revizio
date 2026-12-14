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
     * Récupère le catalogue accessible à un utilisateur.
     *
     * Paramètres testés dans la requête HTTP :
     * - GET : l'identifiant utilisateur est reçu dans l'URL comme $userId.
     * - $userId doit être renseigné et correspondre à un utilisateur existant.
     *
     * Exemple d'appel : GET /api/catalogue/1
     */
    public function catalogue($userId = null): ResponseInterface
    {
        // 1. Vérifie que l'identifiant utilisateur est présent dans l'URL.
        if (empty($userId)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Le paramètre user_id est obligatoire.',
            ]);
        }

        // 2. Recherche l'utilisateur dans la table createur grâce à Eloquent.
        $user = Createur::select('id', 'nom', 'role', 'id_matiere', 'statut')->find((int) $userId);

        // 3. Vérifie que l'utilisateur existe avant de retourner le catalogue.
        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Utilisateur introuvable.',
            ]);
        }

        // 4. Récupère les matières et les cours disponibles, puis les renvoie au format JSON.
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
     *
     * Paramètres testés dans la requête HTTP :
     * - GET : l'identifiant du quiz est reçu dans l'URL comme $quizId.
     * - $quizId doit permettre de trouver un quiz existant.
     *
     * Exemple d'appel : GET /api/quiz/1
     */
    public function quiz($quizId = null): ResponseInterface
    {
        // 1. Charge avec Eloquent le quiz demandé et ses questions.
        // 2. Charge les réponses liées à chaque question grâce aux relations Eloquent.
        // 3. Sélectionne uniquement les données nécessaires afin de ne pas exposer est_correct.
        $quiz = Quiz::with(['questions.reponses' => function ($query) {
            $query->select('id', 'texte', 'id_1');
        }])->find($quizId);

        // 4. Vérifie que le quiz existe dans la base de données.
        if (! $quiz) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Quiz introuvable.',
            ]);
        }

        // 5. Retourne le quiz, ses questions et ses réponses au format JSON.
        return $this->response->setJSON([
            'status' => 'success',
            'quiz'   => $quiz,
        ]);
    }

    /**
     * Récupère le résumé d'un cours (informations principales sans charger de vue HTML).
     *
     * Paramètres testés dans la requête HTTP :
     * - GET : l'identifiant du cours est reçu dans l'URL comme $coursId.
     * - $coursId doit permettre de trouver un cours existant.
     *
     * Exemple d'appel : GET /api/cours/7/resume
     */
    public function resumeCours($coursId = null): ResponseInterface
    {
        // 1. Recherche le cours demandé dans la base grâce à Eloquent.
        $cours = Cours::find($coursId);

        // 2. Vérifie que l'identifiant correspond à un cours existant.
        if (! $cours) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Cours introuvable.',
            ]);
        }

        // 3. Sélectionne les informations utiles du cours pour construire le résumé.
        // 4. Retourne les données retenues au format JSON.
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
     *
     * Paramètres testés dans le corps JSON de la requête HTTP :
     * - user_id doit être renseigné : identifiant de l'utilisateur.
     * - quiz_id doit être renseigné : identifiant du quiz traité.
     * - reponses doit être renseigné et être un tableau.
     * - Chaque élément peut contenir question_id et reponse_id.
     *
     * Exemple d'appel : POST /api/quiz/reponses
     * Corps attendu : {"user_id": 1, "quiz_id": 1, "reponses": [{"question_id": 1, "reponse_id": 2}]}
     */
    public function sauvegarderReponses(): ResponseInterface
    {
        // 1. Récupère le corps JSON envoyé dans la requête HTTP.
        $payload = $this->request->getJSON(true);

        // 2. Vérifie la présence de user_id, quiz_id et du tableau reponses.
        if (empty($payload['user_id']) || empty($payload['quiz_id']) || ! isset($payload['reponses']) || ! is_array($payload['reponses'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Paramètres attendus : user_id, quiz_id, reponses (tableau).',
            ]);
        }

        // 3. Initialise le score, le nombre total de réponses et les détails.
        $score = 0;
        $total = count($payload['reponses']);
        $details = [];

        // 4. Parcourt chaque réponse soumise dans le tableau reponses.
        foreach ($payload['reponses'] as $item) {
            // 5. Récupère les identifiants de la question et de la réponse choisis.
            $questionId = $item['question_id'] ?? null;
            $reponseId  = $item['reponse_id'] ?? null;

            // 6. Recherche la réponse en base et vérifie si elle est correcte.
            $rep = Reponse::find($reponseId);
            $estCorrecte = ($rep && (int) $rep->est_correct === 1);

            // 7. Ajoute un point au score si la réponse est correcte.
            if ($estCorrecte) {
                $score++;
            }

            // 8. Conserve le résultat de cette réponse dans les détails renvoyés.
            $details[] = [
                'question_id'  => $questionId,
                'reponse_id'   => $reponseId,
                'est_correcte' => $estCorrecte,
            ];
        }

        // 9. Retourne l'identifiant utilisateur, l'identifiant du quiz, le score et les détails.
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