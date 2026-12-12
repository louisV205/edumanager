<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'created_by_user_id',
        'title',
        'content',
        'scope',
        'section_id',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('notifications.status', 'Đã đăng')
            ->where(fn (Builder $notice) => $notice->whereNull('notifications.published_at')
                ->orWhere('notifications.published_at', '<=', now()));
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(CourseSection::class, 'section_id');
    }

    public function recipients()
    {
        return $this->belongsToMany(User::class, 'notification_recipients')
                    ->withPivot('is_read', 'read_at')
                    ->withTimestamps();
    }
}
