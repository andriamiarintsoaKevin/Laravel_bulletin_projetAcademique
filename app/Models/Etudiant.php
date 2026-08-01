<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Etudiant extends Model
{
    //
    //
    use HasFactory, Searchable;
    protected $table = 'etudiants';
    protected $perPage = 7;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nom', 'prenom', 'classees_id'];

    public function classees()
    {
        return $this->belongsTo(Classee::class, 'classees_id');
    }

    public function bulletin()
    {
        return $this->hasMany(\App\Models\Bulletin::class, 'etudiants_id', 'id');
    }
    public function toSearchableArray()
    {
        return [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
        ];
    }
}
