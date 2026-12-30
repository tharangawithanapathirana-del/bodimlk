<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'status'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isSeeker(): bool { return $this->role === 'seeker'; }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function savedListings()
    {
        return $this->belongsToMany(Listing::class, 'saved_listings')->withTimestamps();
    }
}