<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoyenContact extends Model
{
    use HasFactory;

    protected $fillable = ['agriculteur_id', 'sapeur_id', 'tri', 'numero', 'type'];
    protected $casts = ['tri' => 'integer'];

    public function sapeur()
    {
        return $this->belongsTo(Sapeur::class);
    }
}
