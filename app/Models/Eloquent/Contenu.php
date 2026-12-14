<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Contenu extends Model
{
    protected $table = 'contenu';
    protected $primaryKey = 'id';
    // Le contenu utilise un identifiant texte créé par l'application.
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id', 'id_1'];

    // Relation : un contenu appartient à une matière.
    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'id_1', 'id');
    }

    // Relation : un contenu peut contenir plusieurs cours.
    public function cours()
    {
        return $this->hasMany(Cours::class, 'id_2', 'id');
    }
}
