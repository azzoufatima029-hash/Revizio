<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $table = 'cours';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['titre', 'description', 'fichier_video', 'date_ajout', 'id_1', 'id_2'];

    public function createur()
    {
        return $this->belongsTo(Createur::class, 'id_1', 'id');
    }

    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_2', 'id');
    }

    public function quiz()
    {
        return $this->hasMany(Quiz::class, 'id_1', 'id');
    }
}
