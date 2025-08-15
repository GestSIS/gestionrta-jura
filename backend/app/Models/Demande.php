<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


enum DemandeStatut: int
{
    case Reference = -1;
    case Edition = 0;
    case Soumise = 1;
    case Traite = 2;
}

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'organisation_id',
        'statut',
        'soumise',
        'message'
    ];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function sapeurs()
    {
        return $this->hasMany(Sapeur::class)->with(['groupes', 'moyensContact'])->orderBy('nom')->orderBy('prenom');
    }
}
