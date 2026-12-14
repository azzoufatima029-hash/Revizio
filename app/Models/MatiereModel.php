<?php

namespace App\Models;

use CodeIgniter\Model;

class MatiereModel extends Model
{
    // Ce modèle représente la table matiere.
    protected $table = 'matiere';
    protected $primaryKey = 'id';
    // Les identifiants des matières sont déjà définis, sans incrémentation automatique.
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    // Seul l'identifiant et le nom peuvent être enregistrés.
    protected $allowedFields = ['id', 'nom'];
}