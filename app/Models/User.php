<?php

namespace App\Models;

use App\Models\Concerns\HasCode;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasCode, HasRoles, Notifiable;

    protected static string $codePrefix = 'ND';

    protected $fillable = ['name', 'email', 'phone', 'password', 'status'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isLocked(): bool
    {
        return $this->status === 'bi_khoa';
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}