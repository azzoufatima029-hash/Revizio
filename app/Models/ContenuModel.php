<?php

namespace App\Models;

use CodeIgniter\Model;

class ContenuModel extends Model
{
    // Ce modèle représente la table contenu.
    protected $table = 'contenu';
    protected $primaryKey = 'id';
    // L'identifiant contenu est composé ailleurs avec du texte, il n'est pas incrémenté automatiquement.
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    // Seules ces deux colonnes peuvent être enregistrées avec ce modèle.
    protected $allowedFields = ['id', 'id_1'];
}