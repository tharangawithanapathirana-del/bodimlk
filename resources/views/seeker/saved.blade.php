@extends('layouts.app')
@section('title', 'Saved Listings')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge mb-1" style="background:#FFF4E8;color:#E65C00;font-weight:600;">♡ Seeker Panel</span>
        <h2 class="fw-bold mb-0">Saved Listings</h2>
    </div>
    <span class="badge" style="background:#FF6A00;color:#fff;font-size:.9rem;padding:.5em 1em;">
        Saved: {{ $saved->count() }}
    </span>
</div>

{{-- Compare Section (FR-08) --}}
@if($compare->count() > 0)
    <div class="card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0">⚖️ Compare Listings</h5>
                <small class="text-muted">Side-by-side comparison of your first {{ $compare->count() }} saved place(s) (up to 3).</small>
            </div>
            @if($compare->count() < 3)
                <span class="badge bg-warning">Save {{ 3 - $compare->count() }} more to compare fully</span>
            @endif
        </div>

        <div class="table-responsive rounded-3 border">
            <table class="table align-middle mb-0 compare-table">
                <thead style="background:#FFF4E8;">
                    <tr>
                        <th style="width:180px;">Feature</th>
                        @foreach($compare as $l)
                            <th>
                                <div class="fw-bold text-dark">{{ $l->title }}</div>
                                <small class="text-muted">Rs {{ number_format($l->rent) }}/mo</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-muted fw-semibold">💰 Rent</th>
                        @foreach($compare as $l)
                            <td><strong class="price-tag">Rs {{ number_format($l->rent) }}</strong></td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">🛏️ Room Type</th>
                        @foreach($compare as $l)
                            <td><span class="badge" style="background:#FFF4E8;color:#E65C00;">{{ ucfirst($l->room_type) }}</span></td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">👤 Gender</th>
                        @foreach($compare as $l)
                            <td>{{ ucfirst($l->gender) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">🍽️ Meals</th>
                        @foreach($compare as $l)
                            <td>
                                @if($l->facilities['meals'] ?? false)
                                    <span class="badge" style="background:#DCFCE7;color:#166534;">✓ Yes</span>
                                @else
                                    <span class="badge bg-light text-muted border">✗ No</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">📶 Wi-Fi</th>
                        @foreach($compare as $l)
                            <td>
                                @if($l->facilities['wifi'] ?? false)
                                    <span class="badge" style="background:#DCFCE7;color:#166534;">✓ Yes</span>
                                @else
                                    <span class="badge bg-light text-muted border">✗ No</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">🚿 Bathroom</th>
                        @foreach($compare as $l)
                            <td>
                                @if($l->facilities['bathroom'] ?? false)
                                    <span class="badge" style="background:#DCFCE7;color:#166534;">✓ Yes</span>
                                @else
                                    <span class="badge bg-light text-muted border">✗ No</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">⭐ Rating</th>
                        @foreach($compare as $l)
                            <td>
                                <span class="rating-star">★</span>
                                <strong>{{ $l->averageRating() }}</strong>
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">🔗 Action</th>
                        @foreach($compare as $l)
                            <td>
                                <a href="{{ route('listings.show', $l) }}" class="btn btn-sm btn-primary">View</a>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Saved Listings Grid --}}
<h5 class="fw-bold mb-3">All Saved Listings</h5>
<div class="row g-4">
    @forelse($saved as $listing)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 overflow-hidden">
                {{-- Photo --}}
                @if($listing->photos->first())
                    <img src="{{ asset('storage/'.$listing->photos->first()->path) }}"
                         class="w-100" style="height:185px;object-fit:cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:185px;background:linear-gradient(135deg,#FFF4E8,#FFD54F);color:#E65C00;font-size:2.4rem;">
                        🏠
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <h6 class="fw-bold mb-0">{{ $listing->title }}</h6>
                        @if($listing->isFull())
                            <span class="badge bg-danger">Full</span>
                        @else
                            <span class="badge bg-success">Available</span>
                        @endif
                    </div>

                    <p class="text-muted small mb-2">
                        {{ ucfirst($listing->room_type) }} · {{ ucfirst($listing->gender) }}
                    </p>

                    <p class="mb-2">
                        <strong class="price-tag">Rs {{ number_format($listing->rent) }}/mo</strong>
                    </p>

                    <p class="small mb-3 text-muted">
                        <span class="rating-star">★</span> {{ $listing->averageRating() }}
                        &nbsp;|&nbsp;
                        @if($listing->facilities['meals'] ?? false) 🍽 @endif
                        @if($listing->facilities['wifi'] ?? false) 📶 @endif
                        @if($listing->facilities['bathroom'] ?? false) 🚿 @endif
                    </p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('listings.show', $listing) }}" class="btn btn-primary btn-sm flex-grow-1">
                            View Details
                        </a>
                        <form action="{{ route('saved.toggle', $listing) }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm" title="Remove from saved">
                                ✕
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center">
                <div class="fs-1 mb-2">🤍</div>
                <h5 class="fw-bold mb-1">No saved listings yet</h5>
                <p class="text-muted mb-3">Save up to 3 boarding places to compare them side by side.</p>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-primary">Search Boarding Places</a>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection

@push('styles')
<style>
    .compare-table th,
    .compare-table td {
        padding: 0.85rem 1rem;
        vertical-align: middle;
    }
    .compare-table tbody th {
        background: #FFFDF9;
        font-size: 0.9rem;
    }
    @media (max-width: 576px) {
        .compare-table th, .compare-table td {
            padding: 0.65rem 0.6rem;
            font-size: 0.85rem;
        }
    }
</style>
@endpush