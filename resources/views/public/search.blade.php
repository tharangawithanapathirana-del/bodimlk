@extends('layouts.app')
@section('title', 'Search results')

@section('content')
<div class="row g-3">
    {{-- Filters --}}
    <div class="col-lg-3">
        <form action="{{ route('search') }}" method="GET" class="card p-3 shadow-sm">
            <h6 class="mb-3">Filters</h6>

            <select name="place" class="form-select mb-2">
                <option value="">📍 Any place</option>
                @foreach($places as $place)
                    <option value="{{ $place->id }}" {{ request('place') == $place->id ? 'selected' : '' }}>
                        {{ $place->name }}
                    </option>
                @endforeach
            </select>

            <div class="row g-2 mb-2">
                <div class="col-6">
                    <input name="min_rent" type="number" class="form-control" placeholder="Min Rs" value="{{ request('min_rent') }}">
                </div>
                <div class="col-6">
                    <input name="max_rent" type="number" class="form-control" placeholder="Max Rs" value="{{ request('max_rent') }}">
                </div>
            </div>

            <select name="gender" class="form-select mb-2">
                <option value="any">Gender: any</option>
                <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
            </select>

            <select name="room_type" class="form-select mb-2">
                <option value="">Any room type</option>
                @foreach(['single', 'shared', 'annex', 'house'] as $rt)
                    <option value="{{ $rt }}" {{ request('room_type') == $rt ? 'selected' : '' }}>{{ ucfirst($rt) }}</option>
                @endforeach
            </select>

            <div class="mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="meals" value="1" id="f-meals" {{ request('meals') ? 'checked' : '' }}>
                    <label class="form-check-label" for="f-meals">Meals</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="wifi" value="1" id="f-wifi" {{ request('wifi') ? 'checked' : '' }}>
                    <label class="form-check-label" for="f-wifi">Wi-Fi</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="bathroom" value="1" id="f-bath" {{ request('bathroom') ? 'checked' : '' }}>
                    <label class="form-check-label" for="f-bath">Attached bathroom</label>
                </div>
            </div>

            <select name="sort" class="form-select mb-2">
                <option value="distance" {{ $sort == 'distance' ? 'selected' : '' }}>Nearest</option>
                <option value="rent_asc" {{ $sort == 'rent_asc' ? 'selected' : '' }}>Rent ↑</option>
                <option value="rent_desc" {{ $sort == 'rent_desc' ? 'selected' : '' }}>Rent ↓</option>
                <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Rating</option>
            </select>

            <button class="btn btn-primary w-100">Apply</button>
        </form>
    </div>

    {{-- Results --}}
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">{{ $listings->count() }} results
                @if($selectedPlace) near <strong>{{ $selectedPlace->name }}</strong> @endif
            </h5>
            <div class="btn-group">
                <button id="btn-list" class="btn btn-sm btn-primary" type="button">List</button>
                <button id="btn-map" class="btn btn-sm btn-outline-primary" type="button">Map</button>
            </div>
        </div>

        <div id="view-list">
            @forelse($listings as $listing)
                <a href="{{ route('listings.show', $listing) }}" class="text-decoration-none text-dark">
                    <div class="card shadow-sm mb-3 listing-card" style="overflow:hidden; transition:all .2s;">
                        <div class="row g-0">
                            <div class="col-md-4">
                                @if($listing->photos->first())
                                    <img src="{{ asset('storage/'.$listing->photos->first()->path) }}"
                                         class="img-fluid rounded-start h-100"
                                         style="object-fit:cover;min-height:150px;width:100%;">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="card-title mb-1">{{ $listing->title }}</h5>
                                        @if($listing->isFull())
                                            <span class="badge bg-danger">Full</span>
                                        @else
                                            <span class="badge bg-success">Available</span>
                                        @endif
                                    </div>
                                    <p class="text-muted small mb-1">
                                        @if(isset($listing->distance))
                                            📍 {{ number_format($listing->distance, 1) }} km
                                            @if($selectedPlace) from {{ $selectedPlace->name }} @endif
                                        @endif
                                    </p>
                                    <p class="mb-1"><strong class="price-tag">Rs {{ number_format($listing->rent) }}/mo</strong></p>
                                    <p class="mb-1 small text-muted">
                                        {{ ucfirst($listing->room_type) }} ·
                                        {{ ucfirst($listing->gender) }} ·
                                        <span class="rating-star">★</span> {{ $listing->averageRating() }}
                                    </p>
                                    <p class="mb-0 small">
                                        @if($listing->facilities['meals'] ?? false) 🍽 @endif
                                        @if($listing->facilities['wifi'] ?? false) 📶 @endif
                                        @if($listing->facilities['bathroom'] ?? false) 🚿 @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="alert alert-info">No listings match your filters.</div>
            @endforelse
        </div>

        <div id="view-map" style="display:none;">
            <div id="search-map" style="height: 500px;" class="border rounded"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const map = L.map('search-map').setView(
        @if($selectedPlace) [{{ $selectedPlace->latitude }}, {{ $selectedPlace->longitude }}] @else [7.8731, 80.7718] @endif,
        {{ $selectedPlace ? 13 : 7 }}
    );
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    @php
        $listingsArray = $mapListings->map(function ($l) {
            return [
                'lat' => $l->latitude,
                'lng' => $l->longitude,
                'title' => $l->title,
                'rent' => $l->rent,
                'url' => route('listings.show', $l),
                'distance' => $l->distance ?? null,
            ];
        })->values()->all();
    @endphp

const listings = @json($listingsArray);

    listings.forEach(l => {
        const marker = L.marker([l.lat, l.lng]).addTo(map);
        const dist = l.distance ? `<br>📍 ${l.distance.toFixed(1)} km` : '';
        marker.bindPopup(`
            <a href="${l.url}" target="_blank"><strong>${l.title}</strong></a>
            <br>Rs ${l.rent}/mo${dist}
        `);
    });

    document.getElementById('btn-list').onclick = () => {
        document.getElementById('view-list').style.display = 'block';
        document.getElementById('view-map').style.display = 'none';
        document.getElementById('btn-list').className = 'btn btn-sm btn-primary';
        document.getElementById('btn-map').className = 'btn btn-sm btn-outline-primary';
    };
    document.getElementById('btn-map').onclick = () => {
        document.getElementById('view-list').style.display = 'none';
        document.getElementById('view-map').style.display = 'block';
        document.getElementById('btn-map').className = 'btn btn-sm btn-primary';
        document.getElementById('btn-list').className = 'btn btn-sm btn-outline-primary';
        setTimeout(() => map.invalidateSize(), 100);
    };
</script>
@endpush