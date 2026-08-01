<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Annee
 *
 * @property $id
 * @property $annees_Scolaire
 * @property $created_at
 * @property $updated_at
 *
 * @property Bnote $bnote
 * @property Bnote $bnote
 * @property Bulletin[] $bulletins
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Annee extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['annees_Scolaire'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bulletins()
    {
        return $this->hasMany(\App\Models\Bulletin::class, 'id', 'annees_id');
    }
}
