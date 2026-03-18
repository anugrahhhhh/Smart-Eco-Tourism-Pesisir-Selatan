<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'roles',
        'phone',
        'address',
        'avatar',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'roles' => 'array',
        ];
    }

    public function getRole(): string
    {
        $roles = $this->roles ?? ['tourist'];
        return $roles[0] ?? 'tourist';
    }

    public function hasRole($role): bool
    {
        $roles = $this->roles ?? ['tourist'];
        return in_array($role, $roles);
    }

    public function hasAnyRole(...$roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }
        return false;
    }

    public function addRole($role): void
    {
        $roles = $this->roles ?? ['tourist'];
        if (!in_array($role, $roles)) {
            $roles[] = $role;
            $this->update(['roles' => $roles]);
        }
    }

    public function removeRole($role): void
    {
        $roles = $this->roles ?? ['tourist'];
        $roles = array_filter($roles, fn($r) => $r !== $role);
        if (!empty($roles)) {
            $this->update(['roles' => array_values($roles)]);
        }
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isTourist(): bool
    {
        return $this->hasRole('tourist');
    }

    public function isStakeholder(): bool
    {
        return $this->hasRole('stakeholder');
    }

    public function getAvatarUrl(): ?string
    {
        if (!$this->avatar) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http')) {
            return $this->avatar;
        }

        return asset('storage/' . $this->avatar);
    }

    public function completedTours()
    {
        return $this->belongsToMany(VirtualTour::class, 'user_virtual_tour');
    }

    public function eventParticipations()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function volunteerActivities()
    {
        return $this->hasMany(Volunteer::class);
    }

    public function environmentalReports()
    {
        return $this->hasMany(EnvironmentalReport::class, 'stakeholder_id');
    }
}