<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fichier extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'uri', 'organisation_id'];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }
}
