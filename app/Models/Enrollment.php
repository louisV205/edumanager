<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    public const REGISTERED = 'Đã đăng ký';

    public const CANCELED = 'Đã hủy';

    protected $fillable = [
        'student_id',
        'section_id',
        'registration_period_id',
        'status',
        'registered_at',
        'canceled_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'canceled_at' => 'datetime',
    ];

    public function scopeRegistered(Builder $query): Builder
    {
        return $query->where('status', self::REGISTERED);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'section_id');
    }

    public function registrationPeriod()
    {
        return $this->belongsTo(RegistrationPeriod::class);
    }
}
