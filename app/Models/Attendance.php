<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'work_date',
        'shift_code',
        'shift_source',
        'checkin_at',
        'checkout_at',
        'strap_status',
        'esc_shoes_status',
        'note',
    ];

    protected $casts = [
        'work_date' => 'date',
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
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
