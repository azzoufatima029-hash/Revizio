<?php

namespace App\Models;

use CodeIgniter\Model;

class QuizModel extends Model
{
    // Ce modèle représente la table quiz.
    protected $table = 'quiz';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    // id_1 relie le quiz à un cours et id_2 relie le quiz à un contenu.
    protected $allowedFields = ['titre', 'id_1', 'id_2'];
}