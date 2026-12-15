<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    // Ce modèle permet d'enregistrer les questions liées à un quiz.
    protected $table = 'question';

    // Le champ id identifie chaque question de manière unique.
    protected $primaryKey = 'id';

    // Les questions sont retournées sous forme de tableaux PHP associatifs.
    protected $returnType = 'array';

    // enonce contient le texte affiché à l'utilisateur.
    // id_1 contient l'identifiant du quiz auquel la question appartient.
    protected $allowedFields = ['enonce', 'id_1'];
}