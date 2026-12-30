<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        
        $exists = Report::where('user_id', auth()->id())
            ->where('listing_id', $listing->id)
            ->where('status', 'open')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already reported this listing.');
        }

        Report::create([
            'user_id' => auth()->id(),
            'listing_id' => $listing->id,
            'reason' => $request->reason,
            'status' => 'open',
        ]);

        return back()->with('success', 'Report submitted. Admin will review it.');
    }
}