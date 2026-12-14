<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Contenu extends Model
{
    protected $table = 'contenu';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id', 'id_1'];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'id_1', 'id');
    }

    public function cours()
    {
        return $this->hasMany(Cours::class, 'id_2', 'id');
    }
}
