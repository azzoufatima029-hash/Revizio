<?php

namespace App\Controllers;

use App\Models\CoursModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Page réservée : si personne n'est connecté, retour à la connexion
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/connexion');
        }

        $idCreateur = session()->get('id');

        // Chaque matière, avec le nombre de cours déposés par ce créateur
        $matieres = \Illuminate\Database\Capsule\Manager::table('matiere')
            ->select('matiere.id', 'matiere.nom')
            ->selectRaw('COUNT(cours.id) AS nb')
            ->leftJoin('contenu', 'contenu.id_1', '=', 'matiere.id')
            ->leftJoin('cours', function ($join) use ($idCreateur) {
                $join->on('cours.id_2', '=', 'contenu.id')
                    ->where('cours.id_1', '=', $idCreateur);
            })
            ->groupBy('matiere.id', 'matiere.nom')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();

        // Ses 6 derniers cours
        $cours = \App\Models\CoursModel::query()
            ->select('cours.id', 'cours.titre', 'cours.date_ajout', 'matiere.nom as matiere')
            ->join('contenu', 'contenu.id', '=', 'cours.id_2')
            ->join('matiere', 'matiere.id', '=', 'contenu.id_1')
            ->where('cours.id_1', $idCreateur)
            ->orderByDesc('cours.date_ajout')
            ->limit(6)
            ->get()
            ->toArray();

        return view('dashboard', [
            'matieres' => $matieres,
            'cours'    => $cours,
        ]);
    }
}