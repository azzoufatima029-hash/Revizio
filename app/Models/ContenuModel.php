<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContenuModel extends Model
{
    protected $table = 'contenu';
    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'id_1'];
}