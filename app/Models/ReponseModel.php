<?php

namespace App\Models;

use CodeIgniter\Model;

class ReponseModel extends Model
{
    // Ce modèle représente les réponses proposées pour une question.
    protected $table = 'reponse';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    // est_correct indique si la réponse vaut 1 (bonne réponse) ou 0 (mauvaise réponse).
    protected $allowedFields = ['texte', 'est_correct', 'id_1'];
}