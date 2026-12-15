<?php

namespace App\Models;

use CodeIgniter\Model;

class ReponseModel extends Model
{
    // Ce modèle permet d'enregistrer les choix proposés pour chaque question.
    protected $table = 'reponse';

    // Le champ id identifie chaque réponse de manière unique.
    protected $primaryKey = 'id';

    // Les réponses sont retournées sous forme de tableaux PHP associatifs.
    protected $returnType = 'array';

    // est_correct vaut 1 pour la bonne réponse et 0 pour les mauvaises réponses.
    // id_1 contient l'identifiant de la question à laquelle appartient le choix.
    protected $allowedFields = ['texte', 'est_correct', 'id_1'];
}