<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    use HasFactory;

    protected $casts = ['abo_rapport_mob' => 'boolean'];

    protected $fillable = ['numero', 'abo_rapport_mob'];

    public function sapeur()
    {
        return $this->belongsTo(Sapeur::class);
    }
}
