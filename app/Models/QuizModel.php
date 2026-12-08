<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizModel extends Model
{
    protected $table = 'quiz';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['titre', 'id_1', 'id_2'];
}