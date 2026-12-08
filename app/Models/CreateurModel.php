<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateurModel extends Model
{
    protected $table = 'createur';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['nom', 'email', 'mot_de_passe', 'role', 'date_creation', 'id_matiere', 'statut', 'code_invitation'];
}