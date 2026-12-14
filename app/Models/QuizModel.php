<?php

namespace App\Models;

use CodeIgniter\Model;

class QuizModel extends Model
{
    protected $table = 'quiz';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['titre', 'id_1', 'id_2'];
}