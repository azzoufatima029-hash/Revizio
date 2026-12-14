<?php

namespace App\Models;

use CodeIgniter\Model;

class CreateurModel extends Model
{
    // Ce modèle représente la table des utilisateurs créateurs.
    protected $table = 'createur';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    // Colonnes autorisées lors de l'inscription ou de l'invitation d'un enseignant.
    protected $allowedFields = ['nom', 'email', 'mot_de_passe', 'role', 'date_creation', 'id_matiere', 'statut', 'code_invitation'];
}