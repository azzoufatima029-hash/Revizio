<?php

namespace App\Controllers;

use App\Models\CreateurModel;
use App\Models\MatiereModel;

class Auth extends BaseController
{
    // Affiche le formulaire d'inscription et crée un compte créateur.
    public function inscription()
    {
        // 1. Charge l'aide de formulaire et les matières disponibles.
        helper(['form']);

        $data['matieres'] = (new MatiereModel())->findAll();

        // 2. Si le formulaire est envoyé, vérifie les données saisies.
        if ($this->request->is('post')) {
            $regles = [
                'nom'          => 'required|min_length[2]|max_length[100]',
                'email'        => 'required|valid_email|is_unique[createur.email]',
                'matiere'      => 'required|is_not_unique[matiere.id]',
                'mot_de_passe' => 'required|min_length[8]',
                'confirmation' => 'required|matches[mot_de_passe]',
            ];

            if ($this->validate($regles)) {
                // 3. Chiffre le mot de passe puis enregistre le nouveau créateur.
                (new CreateurModel())->insert([
                    'nom'           => $this->request->getPost('nom'),
                    'email'         => $this->request->getPost('email'),
                    'mot_de_passe'  => password_hash($this->request->getPost('mot_de_passe'), PASSWORD_DEFAULT),
                    'role'          => 'createur',
                    'date_creation' => date('Y-m-d H:i:s'),
                    'id_matiere'    => $this->request->getPost('matiere'),
                ]);

                return redirect()->to('/connexion')->with('succes', 'Compte créé, vous pouvez vous connecter.');
            }
        }

        return view('auth/inscription', $data);
    }

    // Affiche la connexion pour les créateurs.
    public function connexion()
    {
        return $this->traiterConnexion('createur');
    }

    // Affiche la connexion réservée à l'administrateur.
    public function connexionAdmin()
    {
        return $this->traiterConnexion('admin');
    }

    // Vérifie une connexion selon le rôle demandé : créateur ou administrateur.
    private function traiterConnexion(string $profil)
    {
        // 1. Prépare les données utilisées par le formulaire de connexion.
        helper(['form']);
        $data = [
            'profil'     => $profil,
            'actionForm' => $profil === 'admin' ? 'admin/connexion' : 'connexion',
        ];

        // 2. Si le formulaire est envoyé, vérifie son format.
        if ($this->request->is('post')) {
            $regles = [
                'email'        => 'required|valid_email',
                'mot_de_passe' => 'required',
            ];

            if ($this->validate($regles)) {
                // 3. Recherche le compte correspondant à l'adresse saisie.
                $user = (new CreateurModel())->where('email', $this->request->getPost('email'))->first();

                // 4. Vérifie que le compte existe, que le mot de passe est correct et que le rôle est attendu.
                if ($user
                    && password_verify($this->request->getPost('mot_de_passe'), (string) $user['mot_de_passe'])
                    && $user['role'] === $profil) {

                    session()->regenerate();
                    // 5. Enregistre les informations importantes dans la session.
                    session()->set([
                        'id'         => $user['id'],
                        'nom'        => $user['nom'],
                        'email'      => $user['email'],
                        'role'       => $user['role'],
                        'id_matiere' => $user['id_matiere'],
                        'isLoggedIn' => true,
                    ]);

                    return redirect()->to($profil === 'admin' ? '/admin/comptes' : '/tableau-de-bord');
                }

                // 6. Affiche un message volontairement identique pour tous les échecs de connexion.
                $data['error'] = 'Email ou mot de passe incorrect.';
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('auth/connexion', $data);
    }

    // Déconnecte l'utilisateur ou l'administrateur.
    public function deconnexion()
    {
        // L'admin revient sur sa page de connexion, les autres sur la page publique
        $role = session()->get('role');
        session()->destroy();

        return redirect()->to($role === 'admin' ? '/admin/connexion' : '/connexion');
    }
}