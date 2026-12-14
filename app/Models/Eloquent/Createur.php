<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Createur extends Model
{
    protected $table = 'createur';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['nom', 'email', 'mot_de_passe', 'role', 'date_creation', 'id_matiere', 'statut', 'code_invitation'];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'id_matiere', 'id');
    }

    public function cours()
    {
        return $this->hasMany(Cours::class, 'id_1', 'id');
    }

    public function quiz()
    {
        return $this->hasMany(Quiz::class, 'id_1', 'id');
    }
}
