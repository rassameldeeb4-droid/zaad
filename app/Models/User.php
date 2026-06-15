<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'role',
        'age',
        'gender',
        'governorate',
        'address',
        'is_active',
        'phone_verified_at',
        'avatar',
    ];

    public function setPhoneAttribute($value)
    {
        $this->attributes['phone'] = normalizePhone($value);
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'role' => UserRole::class,
            'age' => 'integer',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function assignedOrders()
    {
        return $this->hasMany(Order::class, 'assigned_employee_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSupervisor(): bool
    {
        return $this->role === UserRole::Supervisor;
    }

    public function isEmployee(): bool
    {
        return $this->role === UserRole::Employee;
    }

    public function isPatient(): bool
    {
        return $this->role === UserRole::Patient;
    }

    public function isManagement(): bool
    {
        return in_array($this->role, [UserRole::Admin, UserRole::Supervisor, UserRole::Employee]);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_employee');
    }

    public function scopeEmployee($query)
    {
        return $query->where('role', UserRole::Employee);
    }
}
