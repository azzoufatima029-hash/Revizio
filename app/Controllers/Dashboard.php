<?php

namespace App\Controllers;

use App\Models\CoursModel;

class Dashboard extends BaseController
{
    // Affiche les informations du créateur connecté sur son tableau de bord.
    public function index()
    {
        // 1. Réserve cette page aux utilisateurs connectés.
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/connexion');
        }

        // 2. Récupère l'identifiant du créateur depuis la session.
        $idCreateur = session()->get('id');

        // 3. Prépare une requête simple sur les matières et leurs cours.
        $db = \Config\Database::connect();

        // Compte les cours du créateur pour chaque matière.
        $matieres = $db->table('matiere')
            ->select('matiere.id, matiere.nom, COUNT(cours.id) AS nb')
            ->join('contenu', 'contenu.id_1 = matiere.id', 'left')
            ->join('cours', 'cours.id_2 = contenu.id AND cours.id_1 = ' . $db->escape($idCreateur), 'left')
            ->groupBy('matiere.id, matiere.nom')
            ->get()
            ->getResultArray();

        // 4. Récupère les six derniers cours du créateur avec le nom de leur matière.
        $cours = (new CoursModel())
            ->select('cours.id, cours.titre, cours.date_ajout, matiere.nom AS matiere')
            ->join('contenu', 'contenu.id = cours.id_2')
            ->join('matiere', 'matiere.id = contenu.id_1')
            ->where('cours.id_1', $idCreateur)
            ->orderBy('cours.date_ajout', 'DESC')
            ->limit(6)
            ->findAll();

        // 5. Transmet les matières et les cours à la vue du tableau de bord.
        return view('dashboard', [
            'matieres' => $matieres,
            'cours'    => $cours,
        ]);
    }
}