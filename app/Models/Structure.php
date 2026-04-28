<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'type',
        'parent_id',
        'programme_id',
        'action_id'
    ];

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function action()
    {
        return $this->belongsTo(Action::class);
    }

    public function parent()
    {
        return $this->belongsTo(Structure::class, 'parent_id');
    }
}