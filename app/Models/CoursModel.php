<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursModel extends Model
{
    protected $table = 'cours';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['titre', 'description', 'fichier_video', 'date_ajout', 'id_1', 'id_2'];
}