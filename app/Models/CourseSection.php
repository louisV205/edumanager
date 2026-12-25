<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    public const PENDING = 'Chờ duyệt';

    public const APPROVED = 'Đã duyệt';

    public const RETURNED = 'Trả lại';

    public const GRADES_PUBLISHED = 'Đã công bố';

    protected $fillable = [
        'course_id',
        'semester_id',
        'lecturer_id',
        'section_code',
        'capacity',
        'current_enrollment',
        'status',
        'grade_status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function schedules()
    {
        return $this->hasMany(SectionSchedule::class, 'section_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'section_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments', 'section_id', 'student_id')
            ->withPivot('status', 'registered_at', 'canceled_at')
            ->withTimestamps();
    }

    public function grades()
    {
        return $this->hasMany(Grade::class, 'section_id');
    }

    public function scopeOpenForRegistration(Builder $query): Builder
    {
        return $query->where('course_sections.status', 'Đang mở')
            ->whereHas('course', fn (Builder $course) => $course->where('status', Course::ACTIVE));
    }

    public function gradesLocked(): bool
    {
        return in_array($this->grade_status, ['Đã khóa', self::PENDING, self::APPROVED, self::GRADES_PUBLISHED], true);
    }

    public function rosterClosed(): bool
    {
        return $this->gradesLocked() || $this->grade_status === 'Đã hoàn tất';
    }

    /** Đọc sĩ số mới nhất trong giao dịch đã khóa lớp, kể cả ở REPEATABLE READ. */
    public function lockedEnrollmentCount(): int
    {
        return $this->enrollments()->registered()->lockForUpdate()->pluck('id')->count();
    }

    public function isFull(): bool
    {
        return $this->current_enrollment >= $this->capacity;
    }
}
