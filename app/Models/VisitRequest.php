<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    protected $fillable = ['user_id', 'listing_id', 'visit_date', 'message', 'status'];
    protected $casts = ['visit_date' => 'date'];

    public function seeker() { return $this->belongsTo(User::class, 'user_id'); }
    public function listing() { return $this->belongsTo(Listing::class); }
}