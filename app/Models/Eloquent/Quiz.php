<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quiz';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['titre', 'id_1', 'id_2'];

    public function cours()
    {
        return $this->belongsTo(Cours::class, 'id_1', 'id');
    }

    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_2', 'id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'id_1', 'id');
    }
}
