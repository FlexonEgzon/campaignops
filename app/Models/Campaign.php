<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'client_name',
        'start_date',
        'end_date',
        'budget',
        'status',
    ];

    public function locations()
    {
        return $this->belongsToMany(Location::class)
            ->withPivot(['slots_per_day'])
            ->withTimestamps();
    }
}
