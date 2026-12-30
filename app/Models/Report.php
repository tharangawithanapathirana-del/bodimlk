<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['user_id', 'listing_id', 'reason', 'status'];

    public function reporter() { return $this->belongsTo(User::class, 'user_id'); }
    public function listing() { return $this->belongsTo(Listing::class); }
}