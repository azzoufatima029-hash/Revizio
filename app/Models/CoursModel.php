<?php

namespace App\Models;

use CodeIgniter\Model;

class CoursModel extends Model
{
    protected $table = 'cours';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['titre', 'description', 'fichier_video', 'date_ajout', 'id_1', 'id_2'];
}