<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingController extends Controller
{
    public function index()
    {
        $listings = auth()->user()->listings()->latest()->paginate(10);
        return view('owner.listings.index', compact('listings'));
    }

    public function create()
    {
        return view('owner.listings.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending'; // FR-15

        $listing = Listing::create($data);
        $this->handlePhotos($request, $listing);

        return redirect()->route('owner.listings.index')
            ->with('success', 'Listing created. It will appear after admin approval.');
    }

    public function show(Listing $listing)
    {
        abort(404); // resource default — අපිට වෙනම show page ඕන නෑ
    }

    public function edit(Listing $listing)
    {
        $this->authorizeOwner($listing);
        return view('owner.listings.edit', compact('listing'));
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeOwner($listing);
        $data = $this->validated($request);
        $data['status'] = 'pending'; // FR-15: edit කළාම ආයෙත් pending

        $listing->update($data);
        $this->handlePhotos($request, $listing);

        return redirect()->route('owner.listings.index')
            ->with('success', 'Listing updated. Waiting for admin approval.');
    }

    public function destroy(Listing $listing)
    {
        $this->authorizeOwner($listing);
        foreach ($listing->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }
        $listing->delete();
        return back()->with('success', 'Listing deleted.');
    }

    // ---------- helpers ----------

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'rent' => 'required|numeric|min:0',
            'key_money' => 'nullable|numeric|min:0',
            'room_type' => 'required|in:single,shared,annex,house',
            'gender' => 'required|in:male,female,any',
            'rules' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'free_places' => 'required|integer|min:0|max:20',
            'meals' => 'nullable|boolean',
            'wifi' => 'nullable|boolean',
            'bathroom' => 'nullable|boolean',
        ]);

        $data['facilities'] = [
            'meals' => (bool)($request->meals ?? false),
            'wifi' => (bool)($request->wifi ?? false),
            'bathroom' => (bool)($request->bathroom ?? false),
        ];
        unset($data['meals'], $data['wifi'], $data['bathroom']);

        return $data;
    }

    private function handlePhotos(Request $request, Listing $listing): void
    {
        // NFR-07 + FR-09: JPG/PNG ≤2MB, max 8 photos
        $request->validate([
            'photos' => 'nullable|array|max:8',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('listings', 'public');
                ListingPhoto::create(['listing_id' => $listing->id, 'path' => $path]);
            }
        }
    }

    private function authorizeOwner(Listing $listing): void
    {
        abort_if($listing->user_id !== auth()->id(), 403);
    }
}