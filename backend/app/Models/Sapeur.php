<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sapeur extends Model
{
    use HasFactory;

    protected $casts = ['traite' => 'boolean', 'hors_effectif' => 'boolean', 'abo_rapport_mob' => 'boolean'];

    protected $fillable = [
        'demande_id',
        'uuid',
        'nom',
        'prenom',
        'email',
        'fonction',
        'adresse',
        'localite',
        'date_naissance',
        'traite',
        'hors_effectif',
        'abo_rapport_mob'
    ];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function groupes()
    {
        return $this->hasMany(Groupe::class);
    }

    public function moyensContact()
    {
        return $this->hasMany(MoyenContact::class)->orderBy('tri');
    }
}
