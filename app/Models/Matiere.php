<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Matiere extends Model
{
    //
    //
    use HasFactory, Searchable;

    protected $table = 'matieres';
    protected $perPage = 7;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['matiere','niveaux', 'coefficients_id'];

    public function coefficients()
    {
        return $this->belongsTo(Coefficient::class, 'coefficients_id');
    }
    public function contenirs()
    {
        return $this->hasMany(\App\Models\Contenir::class, 'matieres_id', 'id');
    }
    public function toSearchableArray()
    {
        return [
            'matiere' => $this->matiere,
        ];
    }
}
