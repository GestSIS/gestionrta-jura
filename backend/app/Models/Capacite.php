<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capacite extends Model
{
    use HasFactory;

    protected $fillable = ['agriculteur_id', 'capacite'];

    public function agriculteur()
    {
        return $this->belongsTo(Agriculteur::class);
    }
}
