<?php

namespace App\Controllers;

use App\Models\CreateurModel;
use App\Models\MatiereModel;

class Admin extends BaseController
{
    // Ce contrôleur gère l'espace d'administration des comptes enseignants.

    // Vérifie que la personne connectée possède le rôle administrateur.
    private function estAdmin(): bool
    {
        return session()->get('isLoggedIn') && session()->get('role') === 'admin';
    }

    // Affiche les comptes enseignants et permet d'en inviter un nouveau.
    public function comptes()
    {
        // 1. Interdit l'accès aux personnes qui ne sont pas administrateurs.
        if (! $this->estAdmin()) {
            return redirect()->to('/admin/connexion');
        }

        helper(['form']);
        $model = new CreateurModel();

        // request représente la requête HTTP reçue par CodeIgniter.
        // is('post') vérifie si l'administrateur a envoyé le formulaire.
        if ($this->request->is('post')) {
            // Ces règles contrôlent côté serveur les valeurs reçues dans le formulaire.
            $regles = [
                'nom'     => 'required|min_length[2]|max_length[100]',
                'email'   => 'required|valid_email|is_unique[createur.email]',
                'matiere' => 'required|is_not_unique[matiere.id]',
            ];

            if ($this->validate($regles)) {
                // 3. Crée un code d'invitation de huit caractères.
                $code = strtoupper(bin2hex(random_bytes(4)));

                // 4. Enregistre l'enseignant comme invité.
                $model->insert([
                    // getPost() lit les valeurs envoyées par le formulaire dans le corps HTTP.
                    'nom'             => $this->request->getPost('nom'),
                    'email'           => $this->request->getPost('email'),
                    'mot_de_passe'    => null,
                    'role'            => 'createur',
                    'date_creation'   => date('Y-m-d H:i:s'),
                    'id_matiere'      => $this->request->getPost('matiere'),
                    'statut'          => 'invite',
                    'code_invitation' => $code,
                ]);

                return redirect()->to('/admin/comptes')
                    ->with('succes', "Enseignant invité. Code d'invitation à lui communiquer : $code");
            }
        }

        // 5. Récupère les enseignants avec leur matière et leur statut.
        $createurs = $model
            ->select('createur.id, createur.nom, createur.email, createur.statut, createur.code_invitation, matiere.nom AS matiere')
            ->join('matiere', 'matiere.id = createur.id_matiere', 'left')
            ->where('createur.role', 'createur')
            ->orderBy('createur.date_creation', 'DESC')
            ->findAll();

        // 6. Transmet les enseignants et les matières à la vue d'administration.
        return view('admin/comptes', [
            'createurs' => $createurs,
            'matieres'  => (new MatiereModel())->findAll(),
        ]);
    }
}