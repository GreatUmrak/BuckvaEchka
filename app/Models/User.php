<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;  // ← ВОТ ЭТО НУЖНО ДОБАВИТЬ
use Filament\Panel;                            // ← И ЭТО ТОЖЕ
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'login',
        'full_name',
        'phone',
        'email',
        'password',
        'role',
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

    public function bookCards(): HasMany
    {
        return $this->hasMany(BookCard::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true; // ← ПУСКАЕМ ВСЕХ (для теста)
        
        // Потом заменим на:
        // return $this->role === 'admin' || $this->email === 'admin@bookworm.local';
    }
}