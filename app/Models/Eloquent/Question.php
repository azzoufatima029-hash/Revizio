<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'question';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['enonce', 'id_1'];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_1', 'id');
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class, 'id_1', 'id');
    }
}
