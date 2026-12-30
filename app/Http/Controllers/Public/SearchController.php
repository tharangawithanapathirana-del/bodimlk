<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Place;
use App\Services\DistanceService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $places = Place::orderBy('name')->get();
        $selectedPlace = $request->filled('place')
            ? Place::find($request->place)
            : null;

        // FR-15: approved listings විතරයි
        $query = Listing::with('photos', 'reviews')
            ->where('status', 'approved');

        // FR-05: filters
        if ($request->filled('min_rent')) {
            $query->where('rent', '>=', $request->min_rent);
        }
        if ($request->filled('max_rent')) {
            $query->where('rent', '<=', $request->max_rent);
        }
        if ($request->filled('gender') && $request->gender !== 'any') {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }
        if ($request->boolean('meals')) {
            $query->where('facilities->meals', true);
        }
        if ($request->boolean('wifi')) {
            $query->where('facilities->wifi', true);
        }
        if ($request->boolean('bathroom')) {
            $query->where('facilities->bathroom', true);
        }

        $listings = $query->get();

        // FR-04 & FR-06: distance from selected place
        if ($selectedPlace) {
            foreach ($listings as $listing) {
                $listing->distance = DistanceService::km(
                    (float) $selectedPlace->latitude,
                    (float) $selectedPlace->longitude,
                    (float) $listing->latitude,
                    (float) $listing->longitude
                );
            }
        }

        // FR-06: sorting
        $sort = $request->get('sort', 'distance');
        $listings = match ($sort) {
            'rent_asc'  => $listings->sortBy('rent')->values(),
            'rent_desc' => $listings->sortByDesc('rent')->values(),
            'rating'    => $listings->sortByDesc(fn($l) => $l->averageRating())->values(),
            default     => $selectedPlace
                            ? $listings->sortBy('distance')->values()
                            : $listings->sortByDesc('created_at')->values(),
        };

        $mapListings = $listings->take(50);

        return view('public.search', compact(
            'places', 'selectedPlace', 'listings', 'sort', 'mapListings'
        ));
    }
}