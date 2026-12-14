<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $table = 'matiere';
    protected $primaryKey = 'id';
    // Les matières utilisent aussi des identifiants textes.
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id', 'nom'];

    // Relation : une matière contient plusieurs contenus.
    public function contenus()
    {
        return $this->hasMany(Contenu::class, 'id_1', 'id');
    }

    // Relation : une matière peut être enseignée par plusieurs créateurs.
    public function createurs()
    {
        return $this->hasMany(Createur::class, 'id_matiere', 'id');
    }
}
