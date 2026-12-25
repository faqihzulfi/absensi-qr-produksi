<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use App\Models\Attendance;
use App\Models\Line;
use App\Models\Group;
use App\Models\Position;
use App\Models\UserPosition;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_code',
        'name',
        'email',
        'password',
        'role',
        'qr_token',
        'category',
        'gender',
        'line_id',
        'group_id',
        'is_active',
        'start_work_date',
        'end_work_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'start_work_date' => 'date',
            'end_work_date' => 'date',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            if (empty($user->qr_token)) {
                $user->qr_token = Str::random(20);
            }
        });
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function line()
    {
        return $this->belongsTo(Line::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function userPositions()
    {
        return $this->hasMany(UserPosition::class);
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class, 'user_positions')
            ->withPivot(['is_primary', 'is_active'])
            ->withTimestamps();
    }

    public function dailyChecklists()
    {
        return $this->hasMany(DailyChecklist::class);
    }

    public function attendanceStatuses()
    {
        return $this->hasMany(DailyAttendanceStatus::class);
    }

    public function dailyAssignments()
    {
        return $this->hasMany(DailyAssignment::class);
    }
}