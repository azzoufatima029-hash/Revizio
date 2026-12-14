<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'question';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['enonce', 'id_1'];

    // Relation : une question appartient à un quiz.
    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_1', 'id');
    }

    // Relation : une question peut avoir plusieurs réponses possibles.
    public function reponses()
    {
        return $this->hasMany(Reponse::class, 'id_1', 'id');
    }
}
