<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Listing;

class SavedController extends Controller
{
    public function index()
    {
        // FR-08: compare up to 3
        $saved = auth()->user()->savedListings()->with('photos', 'reviews')->get();
        $compare = $saved->take(3);

        return view('seeker.saved', compact('saved', 'compare'));
    }

    public function toggle(Listing $listing)
    {
        auth()->user()->savedListings()->toggle($listing->id);

        return back()->with('success', 'Saved list updated.');
    }
}