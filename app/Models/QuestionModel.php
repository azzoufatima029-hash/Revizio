<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    // Ce modèle représente les questions d'un quiz.
    protected $table = 'question';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    // enonce contient le texte de la question et id_1 contient l'identifiant du quiz.
    protected $allowedFields = ['enonce', 'id_1'];
}