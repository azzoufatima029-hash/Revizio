<?php

namespace App\Models;

use CodeIgniter\Model;

class ContenuModel extends Model
{
    protected $table = 'contenu';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['id', 'id_1'];
}