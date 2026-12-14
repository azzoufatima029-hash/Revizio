<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $table = 'matiere';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id', 'nom'];

    public function contenus()
    {
        return $this->hasMany(Contenu::class, 'id_1', 'id');
    }

    public function createurs()
    {
        return $this->hasMany(Createur::class, 'id_matiere', 'id');
    }
}
