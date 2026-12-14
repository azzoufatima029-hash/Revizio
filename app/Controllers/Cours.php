<?php

namespace App\Controllers;

use App\Models\ContenuModel;
use App\Models\CoursModel;
use App\Models\MatiereModel;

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
                'video'       => 'uploaded[video]|max_size[video,51200]',
            ];

            if ($this->validate($regles)) {
                // 4. Déplace la vidéo et lui donne un nom créé automatiquement.
                $fichier = $this->request->getFile('video');
                $nomFichier = $fichier->getRandomName();
                
                $cibleMove = FCPATH . 'uploads/videos';
                log_message('info', 'On essaie d\'écrire dans le repertoire suivant:' . $cibleMove);
                $fichier->move($cibleMove, $nomFichier);

                // 5. Crée un identifiant texte pour le contenu du cours.
                $idContenu = uniqid('c_');
                (new ContenuModel())->insert([
                    'id'   => $idContenu,
                    'id_1' => $this->request->getPost('matiere'),
                ]);

                // 6. Enregistre le cours avec son contenu et son créateur connecté.
                (new CoursModel())->insert([
                    'titre'         => $this->request->getPost('titre'),
                    'description'   => $this->request->getPost('description'),
                    'fichier_video' => $nomFichier,
                    'date_ajout'    => date('Y-m-d H:i:s'),
                    'id_1'          => session()->get('id'),
                    'id_2'          => $idContenu,
                ]);

                return redirect()->to('/cours/ajouter')->with('succes', 'Le cours a bien été ajouté.');
            }
        }

        return view('cours/ajouter', $data);
    }

    // Affiche la liste de tous les cours.
    public function index()
    {
        $coursModel = new CoursModel();
        $data['cours'] = $coursModel->findAll();

        return view('cours/liste', $data);
    }
}