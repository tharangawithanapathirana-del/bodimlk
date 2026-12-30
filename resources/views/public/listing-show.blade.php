@extends('layouts.app')
@section('title', $listing->title)

@section('content')
<div class="row">
    <div class="col-lg-8">
        @if($listing->photos->count())
            <div id="photoCarousel" class="carousel slide mb-3 rounded overflow-hidden shadow-sm">
                <div class="carousel-inner">
                    @foreach($listing->photos as $i => $photo)
                        <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/'.$photo->path) }}" class="d-block w-100"
                                 style="height:400px;object-fit:cover;">
                        </div>
                    @endforeach
                </div>
                @if($listing->photos->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#photoCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#photoCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                @endif
            </div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h2>{{ $listing->title }}</h2>
                    @if($listing->isFull())
                        <span class="badge bg-danger align-self-start">Full</span>
                    @else
                        <span class="badge bg-success align-self-start">{{ $listing->free_places }} free</span>
                    @endif
                </div>
                <p class="h4 text-primary">Rs {{ number_format($listing->rent) }}/mo</p>
                @if($listing->key_money)
                    <p class="text-muted small">Key money: Rs {{ number_format($listing->key_money) }}</p>
                @endif
                <p><span class="rating-star">★</span> {{ $listing->averageRating() }} ({{ $listing->reviews->count() }} reviews)</p>
                <hr>
                <p>{{ $listing->description }}</p>

                <h6>Facilities</h6>
                <ul class="list-unstyled">
                    <li>🍽 Meals: {{ ($listing->facilities['meals'] ?? false) ? 'Yes' : 'No' }}</li>
                    <li>📶 Wi-Fi: {{ ($listing->facilities['wifi'] ?? false) ? 'Yes' : 'No' }}</li>
                    <li>🚿 Attached bathroom: {{ ($listing->facilities['bathroom'] ?? false) ? 'Yes' : 'No' }}</li>
                </ul>

                <h6>Rules</h6>
                <p>{{ $listing->rules ?: 'No specific rules.' }}</p>

                <h6>Location</h6>
                <div id="detail-map" style="height: 280px;" class="border rounded mb-3"></div>

                {{-- NFR-03: owner phone only for logged-in users --}}
                <h6>Contact</h6>
                @auth
                    <p>Owner: <strong>{{ $listing->owner->name }}</strong></p>
                    <a href="tel:{{ $listing->owner->phone }}" class="btn btn-primary">
                        📞 {{ $listing->owner->phone }}
                    </a>
                @else
                    <p class="text-muted">
                        <a href="{{ route('login') }}">Login</a> to see contact details.
                    </p>
                @endauth
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Reviews ({{ $listing->reviews->count() }})</h5>
                @auth
                    @php
                        $canReview = \App\Models\VisitRequest::where('user_id', auth()->id())
                            ->where('listing_id', $listing->id)
                            ->where('status', 'accepted')
                            ->exists();
                        $myReview = \App\Models\Review::where('user_id', auth()->id())
                            ->where('listing_id', $listing->id)
                            ->first();
                    @endphp
                    @if($canReview)
                        <form action="{{ route('reviews.store', $listing) }}" method="POST" class="border rounded p-3 mb-3 bg-light">
                            @csrf
                            <h6>{{ $myReview ? 'Update your review' : 'Write a review' }}</h6>
                            <select name="rating" class="form-select mb-2" required>
                                <option value="">Choose rating</option>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" {{ $myReview && $myReview->rating == $i ? 'selected' : '' }}>{{ $i }} ★</option>
                                @endfor
                            </select>
                            <textarea name="comment" class="form-control mb-2" rows="2" placeholder="Your experience...">{{ $myReview->comment ?? '' }}</textarea>
                            <button class="btn btn-primary btn-sm">Submit</button>
                        </form>
                    @endif
                @endauth
                @forelse($listing->reviews as $review)
                    <div class="border-bottom py-2">
                        <strong>{{ $review->user->name }}</strong>
                        <span class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </span>
                        <p class="mb-0 small">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted">No reviews yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
    <div class="card shadow-sm sticky-top" style="top:80px;">
        <div class="card-body">
            @auth
                {{-- Visit request form (FR-11) --}}
                <form action="{{ route('visits.store', $listing) }}" method="POST">
                    @csrf
                    <h5>Request a visit</h5>
                    <input type="date" name="visit_date" class="form-control mb-2" required min="{{ now()->toDateString() }}">
                    <textarea name="message" class="form-control mb-2" rows="3" placeholder="Message to owner (optional)"></textarea>
                    <button class="btn btn-primary w-100 mb-2">Send request</button>
                </form>

                {{-- Save / Unsave (FR-08) --}}
                <form action="{{ route('saved.toggle', $listing) }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-secondary w-100">
                        {{ auth()->user()->savedListings->contains($listing) ? '💔 Remove from saved' : '♡ Save listing' }}
                    </button>
                </form>

                {{-- Report (FR-14) --}}
                <button class="btn btn-link btn-sm text-danger p-0 mt-2" data-bs-toggle="modal" data-bs-target="#reportModal">
                    Report this listing
                </button>
            @else
                <p class="mb-0">Login to save or request a visit.</p>
                <a href="{{ route('login') }}" class="btn btn-primary w-100 mt-2">Login</a>
            @endauth
        </div>
    </div>
</div>

{{-- Report modal --}}
@auth
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('reports.store', $listing) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Report listing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <textarea name="reason" class="form-control" rows="3" placeholder="Why is this listing false/unsuitable?" required></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger">Submit report</button>
            </div>
        </form>
    </div>
</div>
@endauth
</div>
@endsection

@push('scripts')
<script>
    const map = L.map('detail-map').setView([{{ $listing->latitude }}, {{ $listing->longitude }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);
    L.marker([{{ $listing->latitude }}, {{ $listing->longitude }}]).addTo(map)
        .bindPopup(@json($listing->title));
</script>
@endpush