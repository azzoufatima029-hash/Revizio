<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table = 'question';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['enonce', 'id_1'];
}