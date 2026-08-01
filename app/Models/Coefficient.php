<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Coefficient
 *
 * @property $id
 * @property $coefficient
 * @property $created_at
 * @property $updated_at
 *
 * @property Matiere $matiere
 * @property Matiere $matiere
 * @property Matiere[] $matieres
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Coefficient extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['coefficient'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function matiere()
    {
        return $this->hasMany(\App\Models\Matiere::class, 'id_coefficient', 'id_coefficient');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function matieres()
    {
        return $this->hasMany(\App\Models\Matiere::class, 'coefficients_id', 'id');
    }
}
