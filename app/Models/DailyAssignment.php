<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyAssignment extends Model
{
    protected $fillable = [
        'user_id',
        'work_date',
        'assigned_group_id',
        'note',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedGroup()
    {
        return $this->belongsTo(Group::class, 'assigned_group_id');
    }

    /** Simpan tanggal tanpa jam, supaya pencarian work_date sama di MySQL dan SQLite. */
    public function setWorkDateAttribute($value): void
    {
        $this->attributes['work_date'] = \Illuminate\Support\Carbon::parse($value)->toDateString();
    }
}
