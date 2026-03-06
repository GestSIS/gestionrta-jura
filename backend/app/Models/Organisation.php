<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'type', 'complement'];

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function agriculteurs()
    {
        return $this->hasMany(Agriculteur::class);
    }
}
