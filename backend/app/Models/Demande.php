<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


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
