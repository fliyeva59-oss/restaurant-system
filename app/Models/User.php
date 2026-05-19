<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    use HasFactory, Notifiable;

    
    protected $fillable = [
        'name',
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
    
    // Admin olub-olmadığını yoxlayır
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Mətbəx heyəti olub-olmadığını yoxlayır
    public function isKitchen(): bool
    {
        return $this->role === 'kitchen';
    }

    // Adi müştəri olub-olmadığını yoxlayır
    public function isCustomer(): bool
    {
        return $this->role === 'customer' || empty($this->role);
    }


    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }
}