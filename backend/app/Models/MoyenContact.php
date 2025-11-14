<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoyenContact extends Model
{
    use HasFactory;

    protected $fillable = ['tri', 'numero', 'type'];
    protected $cast = ['tri' => 'integer'];

    public function sapeur()
    {
        return $this->belongsTo(Sapeur::class);
    }
}
