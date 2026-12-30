<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Review;
use App\Models\VisitRequest;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        
        $hasAcceptedVisit = VisitRequest::where('user_id', auth()->id())
            ->where('listing_id', $listing->id)
            ->where('status', 'accepted')
            ->exists();

        abort_unless($hasAcceptedVisit, 403, 'You can review only after an accepted visit.');

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'listing_id' => $listing->id],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return back()->with('success', 'Review saved.');
    }
}