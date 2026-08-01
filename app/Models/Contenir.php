<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Contenir extends Model
{
    protected $table = 'contenirs';
    protected $perPage = 7;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['bulletins_id', 'matieres_id', 'note', 'observation'];
    public function bulletin()
    {
        return $this->belongsTo(Bulletin::class, 'bulletins_id');
    }
    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'matieres_id');
    }
}
