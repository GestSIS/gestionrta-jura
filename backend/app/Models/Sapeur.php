<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sapeur extends Model
{
    use HasFactory;

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }
}
