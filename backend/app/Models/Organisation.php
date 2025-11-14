<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'type'];

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }
}
