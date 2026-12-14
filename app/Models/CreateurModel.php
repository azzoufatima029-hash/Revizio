<?php

namespace App\Models;

use CodeIgniter\Model;

class CreateurModel extends Model
{
    protected $table = 'createur';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['nom', 'email', 'mot_de_passe', 'role', 'date_creation', 'id_matiere', 'statut', 'code_invitation'];
}