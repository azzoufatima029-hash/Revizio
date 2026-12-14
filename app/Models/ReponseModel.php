<?php

namespace App\Models;

use CodeIgniter\Model;

class ReponseModel extends Model
{
    protected $table = 'reponse';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['texte', 'est_correct', 'id_1'];
}