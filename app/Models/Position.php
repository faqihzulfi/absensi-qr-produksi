<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'line_id',
        'code',
        'name',
        'sort_order',
        'is_active',
    ];

    public function line()
    {
        return $this->belongsTo(Line::class);
    }

    public function userPositions()
    {
        return $this->hasMany(UserPosition::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_positions')
            ->withPivot(['is_primary', 'is_active'])
            ->withTimestamps();
    }
}