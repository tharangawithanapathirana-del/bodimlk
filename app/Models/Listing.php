<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'rent', 'key_money',
        'room_type', 'gender', 'facilities', 'rules',
        'latitude', 'longitude', 'free_places', 'status',
    ];

    protected $casts = [
        'facilities' => 'array',
        'rent' => 'decimal:2',
        'key_money' => 'decimal:2',
    ];

    public function owner() { return $this->belongsTo(User::class, 'user_id'); }
    public function photos() { return $this->hasMany(ListingPhoto::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function visitRequests() { return $this->hasMany(VisitRequest::class); }

    public function isFull(): bool { return $this->free_places < 1; }
    public function isApproved(): bool { return $this->status === 'approved'; }

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }
}