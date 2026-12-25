<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'code',
        'name',
        'line_id',
        'is_fixed_shift',
        'fixed_shift_code',
        'is_active',
    ];

    public function line()
    {
        return $this->belongsTo(Line::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}