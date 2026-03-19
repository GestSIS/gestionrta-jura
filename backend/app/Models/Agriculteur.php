<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agriculteur extends Model
{
    use HasFactory;

    protected $casts = ['reference' => 'boolean', 'organisation_id' => 'integer', 'tri' => 'integer'];

    protected $fillable = [
        'organisation_id',
        'reference',
        'communes',
        'lieudit',
        'agriculteur',
        'traite',
        'tri'
    ];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function capacites()
    {
        return $this->hasMany(Capacite::class);
    }

    public function moyensContact()
    {
        return $this->hasMany(MoyenContact::class)->orderBy('tri');
    }
}
