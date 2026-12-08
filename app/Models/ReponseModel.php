<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReponseModel extends Model
{
    protected $table = 'reponse';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['texte', 'est_correct', 'id_1'];
}