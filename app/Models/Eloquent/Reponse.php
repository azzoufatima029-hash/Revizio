<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    protected $table = 'reponse';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['texte', 'est_correct', 'id_1'];

    // Relation : une réponse appartient à une question.
    public function question()
    {
        return $this->belongsTo(Question::class, 'id_1', 'id');
    }
}
