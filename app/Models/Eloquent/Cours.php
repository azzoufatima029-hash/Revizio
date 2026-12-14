<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    // Configuration simple de la table et de sa clé principale.
    protected $table = 'cours';
    protected $primaryKey = 'id';
    public $timestamps = false;
    // Colonnes pouvant être remplies automatiquement avec Eloquent.
    protected $fillable = ['titre', 'description', 'fichier_video', 'date_ajout', 'id_1', 'id_2'];

    // Relation : un cours appartient à un créateur.
    public function createur()
    {
        return $this->belongsTo(Createur::class, 'id_1', 'id');
    }

    // Relation : un cours appartient à un contenu.
    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_2', 'id');
    }

    // Relation : un cours peut avoir plusieurs quiz.
    public function quiz()
    {
        return $this->hasMany(Quiz::class, 'id_1', 'id');
    }
}
