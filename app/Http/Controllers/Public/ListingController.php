<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Listing;

class ListingController extends Controller
{
    public function show(Listing $listing)
    {
        abort_if($listing->status !== 'approved', 404);

        $listing->load('photos', 'owner', 'reviews.user');

        return view('public.listing-show', compact('listing'));
    }
}