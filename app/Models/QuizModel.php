<?php

namespace App\Models;

use CodeIgniter\Model;

class QuizModel extends Model
{
    // Ce modèle permet au contrôleur de lire et d'insérer des quiz dans la table quiz.
    protected $table = 'quiz';

    // Le champ id identifie chaque quiz de manière unique.
    protected $primaryKey = 'id';

    // Les résultats sont retournés sous forme de tableaux PHP associatifs.
    protected $returnType = 'array';

    // id_1 relie le quiz à son cours et id_2 relie éventuellement le quiz à un contenu.
    // Seuls ces champs peuvent être enregistrés depuis les méthodes du modèle.
    protected $allowedFields = ['titre', 'id_1', 'id_2'];
}