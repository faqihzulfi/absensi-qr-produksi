<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyChecklist extends Model
{
    protected $fillable = [
        'user_id',
        'work_date',
        'wrist_ab_checked',
        'wrist_bc_checked',
        'shoes_right_checked',
        'shoes_left_checked',
        'cap_checked',
    ];

    protected $casts = [
        'work_date' => 'date',
        'wrist_ab_checked' => 'boolean',
        'wrist_bc_checked' => 'boolean',
        'shoes_right_checked' => 'boolean',
        'shoes_left_checked' => 'boolean',
        'cap_checked' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Simpan tanggal tanpa jam, supaya pencarian work_date sama di MySQL dan SQLite. */
    public function setWorkDateAttribute($value): void
    {
        $this->attributes['work_date'] = \Illuminate\Support\Carbon::parse($value)->toDateString();
    }
}
