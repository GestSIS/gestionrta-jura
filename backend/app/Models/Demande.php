<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

enum DemandeStatut: int
{
    case Reference = -1;
    case Edition = 0;
    case Soumise = 1;
    case EnCours = 2;
    case Traitee = 3;
}

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'organisation_id',
        'statut',
        'soumise',
        'message',
        'updated_at',
        'en_traitement',
        'traitee',
    ];

    protected function casts(): array
    {
        return [
            'soumise' => 'datetime',
            'en_traitement' => 'datetime',
            'traitee' => 'datetime',
        ];
    }

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function sapeurs()
    {
        return $this->hasMany(Sapeur::class)->with(['groupes', 'moyensContact'])->orderBy('nom')->orderBy('prenom');
    }
}
