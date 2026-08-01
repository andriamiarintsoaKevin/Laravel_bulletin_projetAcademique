<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Classee
 *
 * @property $id
 * @property $classe
 * @property $created_at
 * @property $updated_at
 *
 * @property Etudiant[] $etudiants
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Classee extends Model
{

    protected $perPage = 7;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['classe'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function etudiants()
    {
        return $this->hasMany(\App\Models\Etudiant::class, 'classees_id', 'id');
    }
}
