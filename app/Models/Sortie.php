<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sortie extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'nature',
        'date_sortie',
        'motif',
    ];

    protected $casts = [
        'date_sortie' => 'date',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
