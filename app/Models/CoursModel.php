<?php

namespace App\Models;

use CodeIgniter\Model;

class CoursModel extends Model
{
    // Nom de la table utilisée dans la base de données.
    protected $table = 'cours';
    // Colonne servant de clé principale.
    protected $primaryKey = 'id';
    // Les résultats sont retournés sous forme de tableaux.
    protected $returnType = 'array';
    // Colonnes autorisées lors de l'ajout ou de la modification d'un cours.
    protected $allowedFields = ['titre', 'description', 'fichier_video', 'date_ajout', 'id_1', 'id_2'];
}