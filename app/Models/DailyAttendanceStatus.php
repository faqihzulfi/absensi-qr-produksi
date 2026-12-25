<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyAttendanceStatus extends Model
{
    protected $fillable = [
        'user_id',
        'work_date',
        'status_code',
        'note',
        'set_by',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function setter()
    {
        return $this->belongsTo(User::class, 'set_by');
    }

    /** Simpan tanggal tanpa jam, supaya pencarian work_date sama di MySQL dan SQLite. */
    public function setWorkDateAttribute($value): void
    {
        $this->attributes['work_date'] = \Illuminate\Support\Carbon::parse($value)->toDateString();
    }
}
