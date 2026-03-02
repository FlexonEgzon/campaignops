<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'city',
        'type',
        'latitude',
        'longitude',
    ];

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class)
            ->withPivot(['slots_per_day'])
            ->withTimestamps();
    }
}
