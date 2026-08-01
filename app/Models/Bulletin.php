<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Bulletin extends Model
{
    //
    //
    use HasFactory, Searchable;
    protected $table = 'bulletins';
    protected $perPage = 7;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['date_bulletin', 'semmestres_id', 'annees_id', 'etudiants_id'];

    public function semmestre()
    {
        return $this->belongsTo(Semmestre::class, 'semmestres_id');
    }
    public function annee()
    {
        return $this->belongsTo(Annee::class, 'annees_id');
    }
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiants_id');
    }

    public function contenirs()
    {
        return $this->hasMany(Contenir::class, 'bulletins_id');
    }
    public function toSearchableArray()
    {
        return [
            'date_bulletin' => $this->date_bulletin
        ];
    }
}
