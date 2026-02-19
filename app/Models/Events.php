<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{

    protected $casts = [
        'itens' => 'array',
    ];

    protected $dates = ['date'];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany('App\Models\User');
    }
}
