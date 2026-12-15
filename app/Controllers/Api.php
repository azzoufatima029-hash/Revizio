<?php

namespace App\Controllers;

use App\Models\Eloquent\Cours;
use App\Models\Eloquent\Createur;
use App\Models\Eloquent\Matiere;
use App\Models\Eloquent\Quiz;
use App\Models\Eloquent\Reponse;
use App\Models\Eloquent\Question;
use CodeIgniter\HTTP\ResponseInterface;

class Api extends BaseController
{
    /**
     * Authentifie un utilisateur distant à partir de son email et de son mot de passe.
     *
     * Paramètres testés dans le corps JSON de la requête POST :
     * - email : adresse électronique du compte existant.
     * - mot_de_passe : mot de passe correspondant au compte.
     *
     * Exemple : POST /api/login
     * Corps : {"email":"createur@example.fr","mot_de_passe":"motDePasse"}
     */
    public function login(): ResponseInterface
    {
        // 1. Lit les données envoyées au format JSON.
        $payload = $this->request->getJSON(true);
        $payload = is_array($payload) ? $payload : [];

        // 2. Vérifie que l'adresse email et le mot de passe sont présents.
        if (empty($payload['email']) || empty($payload['mot_de_passe'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Les paramètres email et mot_de_passe sont obligatoires.',
            ]);
        }

        // 3. Recherche le compte correspondant à l'adresse email.
        $user = Createur::where('email', trim((string) $payload['email']))->first();


         //$payload est une variable qui contient les données reçues depuis le corps de la requête JSON.
        // 4. Vérifie le mot de passe sans le conserver en clair.
        if (! $user || ! password_verify(
            (string) $payload['mot_de_passe'],
            (string) $user->mot_de_passe
        )) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Identifiants incorrects.',
            ]);
        }

        // 5. Crée un jeton court signé avec une clé secrète locale.
        $token = $this->creerJeton((int) $user->id);

        // 6. Retourne les informations utiles au client et le jeton Bearer.
        return $this->response->setJSON([
            'status' => 'success',
            'token_type' => 'Bearer',
            'expires_in' => 3600,
            'token' => $token,
            'user' => [
                'id' => (int) $user->id,
                'nom' => $user->nom,
                'role' => $user->role,
            ],
        ]);
    }

    /**
     * Crée un jeton signé sans enregistrer de mot de passe côté client.
     * Le jeton contient l'identifiant utilisateur et une date d'expiration.
     */
    private function creerJeton(int $userId): string
    {
        // 1. Le jeton reste valable pendant une heure.
        $expiration = time() + 3600;
        $contenu = base64_encode($userId . ':' . $expiration);

        // 2. Une signature HMAC empêche la modification du contenu.
        $signature = hash_hmac('sha256', $contenu, $this->cleSecreteApi());

        // 3. Le client reçoit les deux parties séparées par un point.
        return $contenu . '.' . $signature;
    }

    // Retourne la clé secrète réservée à la signature des jetons API.
    private function cleSecreteApi(): string
    {
        $secret = (string) env('API_SECRET', '');
        if ($secret === '') {
            throw new \RuntimeException('La clé API_SECRET n\'est pas configurée.');
        }
        return $secret;
    }

    /**
     * Lit l'en-tête Authorization et vérifie l'identité et la durée du jeton.
     * Retourne l'identifiant utilisateur authentifié ou null si le jeton est invalide.
     */
    private function verifierJeton(): ?int
    {
        // 1. Lit l'en-tête attendu : Authorization: Bearer <jeton>.
        $authorization = trim($this->request->getHeaderLine('Authorization'));
        if (! str_starts_with($authorization, 'Bearer ')) {
            return null;
        }

        $token = trim(substr($authorization, 7));
        $parties = explode('.', $token);
        if (count($parties) !== 2) {
            return null;
        }

        [$contenu, $signature] = $parties;

        // 2. Vérifie que la signature correspond exactement au contenu reçu.
        $signatureAttendue = hash_hmac('sha256', $contenu, $this->cleSecreteApi());
        if (! hash_equals($signatureAttendue, $signature)) {
            return null;
        }

        // 3. Décompose l'identifiant utilisateur et la date d'expiration.
        $decompose = explode(':', (string) base64_decode($contenu, true));
        if (count($decompose) !== 2) {
            return null;
        }

        [$userId, $expiration] = $decompose;

        // 4. Refuse les identifiants invalides et les jetons expirés.
        if (! ctype_digit($userId) || ! ctype_digit($expiration) || (int) $expiration < time()) {
            return null;
        }

        return (int) $userId;
    }

    // Retourne une réponse JSON standard lorsque aucun jeton valide n'est fourni.
    private function reponseAuthentificationRequise(): ResponseInterface
    {
        return $this->response->setStatusCode(401)->setJSON([
            'status' => 'error',
            'message' => 'Authentification requise. Utilisez Authorization: Bearer <token>.',
        ]);
    }

    /**
     * Catalogue distant protégé.
     * GET /api/auth/catalogue/{id}
     * L'identifiant demandé doit correspondre à l'utilisateur du jeton.
     */
    public function catalogueAuth($userId = null): ResponseInterface
    {
        $authUserId = $this->verifierJeton();
        if ($authUserId === null) {
            return $this->reponseAuthentificationRequise();
        }
        if ((int) $userId !== $authUserId) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Le catalogue demandé appartient à un autre utilisateur.',
            ]);
        }
        return $this->catalogue($userId);
    }

    /**
     * Quiz distant protégé.
     * GET /api/auth/quiz/{quizId}
     * Le jeton est vérifié avant toute récupération du quiz.
     */
    public function quizAuth($quizId = null): ResponseInterface
    {
        if ($this->verifierJeton() === null) {
            return $this->reponseAuthentificationRequise();
        }
        return $this->quiz($quizId);
    }

    /**
     * Résumé distant protégé.
     * GET /api/auth/cours/{coursId}/resume
     * Le jeton est vérifié avant toute récupération du cours.
     */
    public function resumeCoursAuth($coursId = null): ResponseInterface
    {
        if ($this->verifierJeton() === null) {
            return $this->reponseAuthentificationRequise();
        }
        return $this->resumeCours($coursId);
    }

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
     * Sauvegarde distante protégée des réponses à un quiz.
     * POST /api/auth/quiz/reponses
     *
     * Paramètres testés dans le JSON :
     * - user_id : doit correspondre à l'utilisateur du jeton.
     * - quiz_id : doit désigner un quiz existant.
     * - reponses : tableau contenant question_id et reponse_id.
     */
    public function sauvegarderReponsesAuth(): ResponseInterface
    {
        // 1. Vérifie que la requête contient un jeton Bearer valide.
        $authUserId = $this->verifierJeton();
        if ($authUserId === null) {
            return $this->reponseAuthentificationRequise();
        }

        // 2. Vérifie le corps JSON avant d'exécuter le calcul du score.
        $payload = $this->request->getJSON(true);
        $payload = is_array($payload) ? $payload : [];
        if (empty($payload['user_id'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Le paramètre user_id est obligatoire.',
            ]);
        }

        // 3. Refuse qu'un utilisateur authentifié enregistre les réponses d'un autre.
        if ((int) $payload['user_id'] !== $authUserId) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Les réponses appartiennent à un autre utilisateur.',
            ]);
        }

        // 4. Réutilise la logique commune de calcul du score.
        return $this->sauvegarderReponses();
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
        $payload = is_array($payload) ? $payload : [];

        // 2. Vérifie la présence de user_id, quiz_id et du tableau reponses.
        if (empty($payload['user_id']) || empty($payload['quiz_id']) || ! isset($payload['reponses']) || ! is_array($payload['reponses'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Paramètres attendus : user_id, quiz_id, reponses (tableau).',
            ]);
        }

        // 3. Vérifie que l'utilisateur appartient à la base de données.
        $user = Createur::find((int) $payload['user_id']);
        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Utilisateur introuvable.',
            ]);
        }

        // 4. Vérifie que le quiz existe avant de vérifier les réponses.
        $quiz = Quiz::find((int) $payload['quiz_id']);
        if (! $quiz) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Quiz introuvable.',
            ]);
        }

        // 5. Initialise le score, le nombre total de réponses et les détails.
        $score = 0;
        $total = count($payload['reponses']);
        $details = [];

        // Parcourt chaque réponse soumise dans le tableau reponses.
        foreach ($payload['reponses'] as $item) {
            // Chaque objet du tableau doit contenir les deux identifiants.
            $questionId = $item['question_id'] ?? null;
            $reponseId  = $item['reponse_id'] ?? null;

            // Vérifie que la question appartient au quiz demandé.
            $question = Question::where('id', $questionId)
                ->where('id_1', (int) $payload['quiz_id'])
                ->first();

            // Vérifie que la réponse appartient à cette question.
            $rep = $question
                ? Reponse::where('id', $reponseId)->where('id_1', $question->id)->first()
                : null;

            // Recherche la valeur enregistrée pour savoir si la réponse est correcte.
            $estCorrecte = (bool) ($rep && (int) $rep->est_correct === 1);

            // Ajoute un point au score si la réponse est correcte.
            if ($estCorrecte) {
                $score++;
            }

            // Conserve le résultat de cette réponse dans les détails renvoyés.
            $details[] = [
                'question_id'  => $questionId,
                'reponse_id'   => $reponseId,
                'est_correcte' => $estCorrecte,
            ];
        }

        // Retourne l'identifiant utilisateur, l'identifiant du quiz, le score et les détails.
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