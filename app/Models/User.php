<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['surname', 'name', 'patronymic', 'login', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManager(): bool { return $this->role === 'manager'; }
    public function isUser(): bool { return $this->role === 'user'; }

    // Вот этот метод нужен для шапки!
    public function fullName(): string
    {
        return trim("{$this->surname} {$this->name} {$this->patronymic}");
    }

    public function orders() { return $this->hasMany(Order::class); }
}