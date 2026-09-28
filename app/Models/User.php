<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'position',
        'status',
        'avatar_path',
        'password',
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
        ];
    }

    public function isDirector(): bool
    {
        return $this->role === 'director';
    }

    public function isSupervisor(): bool
    {
        return $this->role === 'supervisor';
    }

    public function isLoanOfficer(): bool
    {
        return $this->role === 'loan_officer';
    }

    public function debts(): HasMany
    {
        return $this->hasMany(Debt::class, 'user_id');
    }

    public function customLoans(): HasMany
    {
        return $this->hasMany(CustomLoan::class, 'user_id');
    }
}
