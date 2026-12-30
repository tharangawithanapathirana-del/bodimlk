<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\VisitRequest;
use Illuminate\Http\Request;

class VisitRequestController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
            'message' => 'nullable|string|max:500',
        ]);

       
        $exists = VisitRequest::where('user_id', auth()->id())
            ->where('listing_id', $listing->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have a pending visit request for this listing.');
        }

        VisitRequest::create([
            'user_id' => auth()->id(),
            'listing_id' => $listing->id,
            'visit_date' => $request->visit_date,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Visit request sent.');
    }

    public function index()
    {
        $requests = auth()->user()
            ->hasMany(VisitRequest::class)
            ->with('listing.photos')
            ->latest()
            ->paginate(10);

        return view('seeker.visit-requests', compact('requests'));
    }
}