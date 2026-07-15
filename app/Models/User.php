<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'staff_no',
        'role',
        'google_id',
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
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function staff(): HasOne
    {
        return $this->hasOne(Staff::class);
    }

    /**
     * The route name the user should land on after authenticating, based on role.
     */
    public function homeRoute(): string
    {
        return match ($this->role) {
            'admin', 'hr' => 'hr.dashboard',
            'management' => 'management.dashboard',
            default => 'staff.dashboard',
        };
    }

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_users');
    }

    /**
     * Determine whether the user has the given role slug.
     */
    public function hasRole(string $slug): bool
    {
        return $this->roles()->where('slug', $slug)->exists();
    }

    /**
     * All role slugs held by the user (pivot roles plus the flat role column).
     *
     * @return array<int, string>
     */
    public function roleSlugs(): array
    {
        return $this->roles()->pluck('slug')->push($this->role)->filter()->unique()->values()->all();
    }

    /**
     * Assign a role to the user by its slug, keeping the flat role column in sync.
     */
    public function assignRole(string $slug): void
    {
        $role = Role::where('slug', $slug)->firstOrFail();

        $this->roles()->syncWithoutDetaching([$role->id]);

        if ($this->role !== $slug) {
            $this->forceFill(['role' => $slug])->save();
        }
    }
}
