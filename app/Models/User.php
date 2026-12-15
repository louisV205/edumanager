<?php

namespace App\Models;

use App\Services\RbacService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'username',
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'address',
        'unit',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public static function phoneRules(bool $required = false): array
    {
        return [$required ? 'required' : 'nullable', 'string', 'max:20', 'regex:/^(?=.*[0-9])[0-9+() .-]+$/'];
    }

    public static function passwordRules(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable', 'string', 'max:72', Password::min(8)->letters()->numbers(),
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (is_string($value) && strlen($value) > 72) {
                    $fail('Mật khẩu vượt quá 72 byte. Hãy dùng mật khẩu ngắn hơn.');
                }
            },
        ];
    }

    public function replacePassword(string $password, ?string $keepSession = null): void
    {
        $this->password = $password;
        $this->revokeSessions($keepSession);
    }

    public function revokeSessions(?string $keepSession = null): void
    {
        $this->setRememberToken(null);
        $this->saveOrFail();
        DB::table('password_reset_tokens')->where('email', $this->email)->delete();

        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $this->id)
                ->when($keepSession, fn ($query) => $query->where('id', '!=', $keepSession))
                ->delete();
        }
    }

    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function hasRole(string $roleName): bool
    {
        if ($this->role === $roleName) {
            return true;
        }

        return $this->roles()->where('name', $roleName)->exists();
    }

    public function hasPermission(string $permissionCode): bool
    {
        return app(RbacService::class)->userHasPermission($this, $permissionCode);
    }

    /**
     * @return list<string>
     */
    public function permissionCodes(): array
    {
        return app(RbacService::class)->permissionsForUser($this);
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function lecturer()
    {
        return $this->hasOne(Lecturer::class);
    }

    public function hasUnreadNotifications(): bool
    {
        return $this->notifications()->published()->wherePivotNull('archived_at')->wherePivot('is_read', false)->exists();
    }

    public function notifications()
    {
        return $this->belongsToMany(Notification::class, 'notification_recipients')
            ->withPivot('is_read', 'read_at')
            ->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isLecturer(): bool
    {
        return $this->role === 'giang_vien';
    }

    public function isStudent(): bool
    {
        return $this->role === 'sinh_vien';
    }
}
