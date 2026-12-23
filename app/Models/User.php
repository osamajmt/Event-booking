<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // "role" is left out on purpose: nobody can make himself admin through a form.
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token', 'api_token_hash'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function events() { return $this->hasMany(Event::class, 'created_by'); }
    public function bookings() { return $this->hasMany(Booking::class); }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
