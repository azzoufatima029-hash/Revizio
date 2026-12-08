<?php

namespace App\Controllers;

use App\Models\CreateurModel;
use App\Models\MatiereModel;

class Admin extends BaseController
{
    // Vrai seulement si la personne connectée est un administrateur
    private function estAdmin(): bool
    {
        return session()->get('isLoggedIn') && session()->get('role') === 'admin';
    }

    public function comptes()
    {
        if (! $this->estAdmin()) {
            return redirect()->to('/admin/connexion');
        }

        helper(['form']);
        $model = new CreateurModel();

        // Invitation d'un enseignant
        if ($this->request->is('post')) {
            $regles = [
                'nom'     => 'required|min_length[2]|max_length[100]',
                'email'   => 'required|valid_email|is_unique[createur.email]',
                'matiere' => 'required|is_not_unique[matiere.id]',
            ];

            if ($this->validate($regles)) {
                // Code d'invitation de 8 caractères, difficile à deviner
                $code = strtoupper(bin2hex(random_bytes(4)));

                CreateurModel::create([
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

        // Liste des enseignants avec leur matière et leur statut
        $createurs = CreateurModel::query()
            ->select('createur.id', 'createur.nom', 'createur.email', 'createur.statut', 'createur.code_invitation', 'matiere.nom as matiere')
            ->leftJoin('matiere', 'matiere.id', '=', 'createur.id_matiere')
            ->where('createur.role', 'createur')
            ->orderByDesc('createur.date_creation')
            ->get()
            ->toArray();

        return view('admin/comptes', [
            'createurs' => $createurs,
            'matieres'  => MatiereModel::all()->toArray(),
        ]);
    }
}