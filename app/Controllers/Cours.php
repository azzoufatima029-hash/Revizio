<?php

namespace App\Controllers;

use App\Models\ContenuModel;
use App\Models\CoursModel;
use App\Models\MatiereModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Cours extends BaseController
{
    // Affiche le formulaire d'ajout puis enregistre un cours envoyé par l'utilisateur.
    public function ajouter()
    {
        // 1. Interdit l'accès aux personnes non connectées.
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/connexion');
        }

        helper(['form']);

        // 2. Charge les matières pour remplir la liste de sélection.
        $data['matieres'] = (new MatiereModel())->findAll();

        // 3. Si le formulaire est envoyé, vérifie les données reçues.
        if ($this->request->is('post')) {
            $regles = [
                'titre'       => 'required|min_length[3]|max_length[150]',
                'description' => 'permit_empty|max_length[50]',
                'matiere'     => 'required|is_not_unique[matiere.id]',
                // uploaded vérifie qu'un fichier valide est arrivé.
                // ext_in compare l'extension reconnue par CI4 avec une liste blanche.
                // mime_in utilise le type détecté sur le serveur, pas celui déclaré par le navigateur.
                'video'       => 'uploaded[video]|max_size[video,51200]|ext_in[video,mp4,webm]|mime_in[video,video/mp4,video/webm]',
            ];

            if ($this->validate($regles)) {
                // 4. Récupère l'objet UploadedFile encapsulé par CodeIgniter.
                $fichier = $this->request->getFile('video');

                // 5. Vérifie l'erreur PHP et la destination avant tout déplacement.
                // hasMoved évite de déplacer deux fois le même fichier temporaire.
                if (! $fichier->isValid() || $fichier->hasMoved()) {
                    return redirect()->back()->withInput()->with('errors', [
                        'video' => $fichier->getErrorString(),
                    ]);
                }

                // 6. Lit les informations fiables AVANT le déplacement.
                // getClientName() n'est pas utilisé pour construire le chemin.
                $mimeDetecte = $fichier->getMimeType();
                $taille = $fichier->getSize();

                // 7. Le nom de la vidéo est créé par le serveur, pas par le professeur.
                // Il est composé d'un identifiant aléatoire et de l'extension reconnue.
                $nomFichier = $fichier->getRandomName();

                // 8. Stocke la vidéo hors de public/ dans writable/uploads/videos/.
                // Cette zone doit être accessible en écriture uniquement par le serveur web.
                $cibleMove = WRITEPATH . 'uploads/videos';
                if (! is_dir($cibleMove)) {
                    mkdir($cibleMove, 0750, true);
                }

                // 9. Déplace le fichier depuis le dossier temporaire PHP.
                if (! $fichier->move($cibleMove, $nomFichier)) {
                    return redirect()->back()->withInput()->with('errors', [
                        'video' => 'La vidéo n\'a pas pu être enregistrée sur le serveur.',
                    ]);
                }

                log_message(
                    'info',
                    'Vidéo téléversée : {nom}, {taille} octets, {mime}',
                    ['nom' => $nomFichier, 'taille' => $taille, 'mime' => $mimeDetecte]
                );

                // 10. Crée un identifiant texte pour le contenu du cours.
                $idContenu = uniqid('c_');
                (new ContenuModel())->insert([
                    'id'   => $idContenu,
                    'id_1' => $this->request->getPost('matiere'),
                ]);

                // 11. Enregistre seulement le nom aléatoire, jamais le chemin fourni par le client.
                (new CoursModel())->insert([
                    'titre'         => $this->request->getPost('titre'),
                    'description'   => $this->request->getPost('description'),
                    'fichier_video' => $nomFichier,
                    'date_ajout'    => date('Y-m-d H:i:s'),
                    'id_1'          => session()->get('id'),
                    'id_2'          => $idContenu,
                ]);

                return redirect()->to('/cours')->with('succes', 'Le cours a bien été ajouté.');
            }
        }

        return view('cours/ajouter', $data);
    }

    // Affiche la liste de tous les cours.
    public function index()
    {
        // Réserve la liste des cours à l'enseignant connecté.
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/connexion');
        }

        // Ne récupère que les cours appartenant au professeur connecté.
        $data['cours'] = (new CoursModel())
            ->select('cours.id, cours.titre, cours.description, cours.fichier_video, cours.date_ajout, matiere.nom AS matiere')
            ->join('contenu', 'contenu.id = cours.id_2')
            ->join('matiere', 'matiere.id = contenu.id_1')
            ->where('cours.id_1', session()->get('id'))
            ->orderBy('cours.date_ajout', 'DESC')
            ->findAll();

        return view('cours/liste', $data);
    }

    /**
     * Sert une vidéo privée par son identifiant de cours.
     *
     * Paramètre HTTP testé :
     * - $coursId est un identifiant numérique obtenu depuis l'URL.
     *
     * Exemple : GET /cours/{coursId}/video
     * L'URL ne contient jamais le nom du fichier stocké sur le disque.
     */
    public function video(int $coursId)
    {
        // 1. Réserve l'affichage des cours aux utilisateurs connectés.
        if (! session()->get('isLoggedIn')) {
            throw PageNotFoundException::forPageNotFound();
        }

        // 2. Récupère le cours par son identifiant, jamais par un nom de fichier.
        $cours = (new CoursModel())->find($coursId);

        // 3. Vérifie l'existence du cours et la propriété du créateur connecté.
        // Une réponse 404 identique évite de révéler les identifiants existants.
        if (! $cours || (int) $cours['id_1'] !== (int) session()->get('id')) {
            throw PageNotFoundException::forPageNotFound();
        }

        // 4. Reconstruit le chemin depuis la base.
        // Le nom est aléatoire et ne peut pas contenir ../ ni /.
        $nomFichier = basename((string) $cours['fichier_video']);
        $chemin = WRITEPATH . 'uploads/videos/' . $nomFichier;

        // Compatibilité temporaire avec les vidéos téléversées avant le changement de stockage.
        // Les nouvelles vidéos doivent toujours être enregistrées dans writable/.
        if (! is_file($chemin)) {
            $ancienChemin = FCPATH . 'uploads/videos/' . $nomFichier;
            if (is_file($ancienChemin)) {
                $chemin = $ancienChemin;
            }
        }

        // 5. Vérifie que le fichier existe réellement sur le serveur.
        if (! is_file($chemin)) {
            throw PageNotFoundException::forPageNotFound();
        }

        // 6. Détecte le MIME côté serveur au moment de l'envoi.
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($chemin) ?: 'application/octet-stream';

        // 7. Autorise seulement les deux formats attendus.
        if (! in_array($mime, ['video/mp4', 'video/webm'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        // 8. Retourne le fichier avec nosniff pour empêcher les mauvaises interprétations.
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'inline')
            ->setBody(file_get_contents($chemin));
    }
}