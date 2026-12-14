<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RegistrationPeriod extends Model
{
    public const OPEN = 'Đang mở';

    public const STATUSES = ['Chưa mở', self::OPEN, 'Đã đóng'];

    public const DEFAULT_MIN_CREDITS = 12;

    public const DEFAULT_MAX_CREDITS = 30;

    protected $fillable = [
        'semester_id',
        'period_name',
        'start_date',
        'end_date',
        'min_credits',
        'max_credits',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public static function gateIsOpen(): bool
    {
        return (bool) DB::table('registration_gate')->where('id', 1)->value('is_open');
    }

    public function scopeCurrentlyOpen(Builder $query, ?bool $gateOpen = null): Builder
    {
        if (! ($gateOpen ?? self::gateIsOpen())) {
            return $query->whereRaw('1 = 0');
        }

        $now = now('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');

        return $query->whereHas('semester', fn ($semester) => $semester->where('status', '!=', 'Đã kết thúc'))
            ->whereIn('status', [self::OPEN, 'ĐANG MỞ'])
            ->where('start_date', '<=', $now)->where('end_date', '>', $now);
    }

    public function isOpen(?bool $gateOpen = null): bool
    {
        return $this->availability($gateOpen) === 'Đang nhận đăng ký';
    }

    public function availability(?bool $gateOpen = null): string
    {
        // Các mốc trong CSDL là giờ Việt Nam.
        $now = now('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');

        return match (true) {
            $this->status === 'Đã đóng' => 'Đã đóng',
            $this->semester?->status === 'Đã kết thúc' => 'Học kỳ đã kết thúc',
            $now >= $this->end_date->format('Y-m-d H:i:s') => 'Hết hạn',
            ! in_array($this->status, [self::OPEN, 'ĐANG MỞ'], true),
            $now < $this->start_date->format('Y-m-d H:i:s') => 'Chưa mở',
            ! ($gateOpen ?? self::gateIsOpen()) => 'Cổng đang đóng',
            default => 'Đang nhận đăng ký',
        };
    }
}
