@extends('layouts.app')
@section('title', 'My Listings')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge mb-1" style="background:#FFF4E8;color:#E65C00;font-weight:600;">🏠 Owner Panel</span>
        <h2 class="fw-bold mb-0">My Listings</h2>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge" style="background:#FF6A00;color:#fff;font-size:.9rem;padding:.5em 1em;">
            Total: {{ $listings->total() }}
        </span>
        <a href="{{ route('owner.listings.create') }}" class="btn btn-primary">
            + Add Listing
        </a>
    </div>
</div>

@if($listings->isEmpty())
    <div class="card p-5 text-center">
        <div class="fs-1 mb-2">🏠</div>
        <h5 class="fw-bold mb-1">No listings yet</h5>
        <p class="text-muted mb-3">Add your first boarding place and wait for admin approval.</p>
        <div>
            <a href="{{ route('owner.listings.create') }}" class="btn btn-primary">+ Add Your First Listing</a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach($listings as $listing)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 overflow-hidden">

                    {{-- Listing Photo --}}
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
                        {{-- Title + Status Badge --}}
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h6 class="fw-bold mb-0">{{ $listing->title }}</h6>

                            @php
                                $statusStyle = [
                                    'pending'  => 'background:#FFE082;color:#7A4B00;',
                                    'approved' => 'background:#FFC107;color:#1F2937;',
                                    'rejected' => 'background:#FEE2E2;color:#991B1B;',
                                ][$listing->status] ?? '';
                                $statusIcon = [
                                    'pending'  => '⏳',
                                    'approved' => '✅',
                                    'rejected' => '❌',
                                ][$listing->status] ?? '';
                            @endphp
                            <span class="badge" style="{{ $statusStyle }}">
                                {{ $statusIcon }} {{ ucfirst($listing->status) }}
                            </span>
                        </div>

                        {{-- Meta --}}
                        <p class="text-muted small mb-2">
                            {{ ucfirst($listing->room_type) }} · {{ ucfirst($listing->gender) }} · {{ $listing->free_places }} places
                            @if($listing->isFull())
                                · <span class="text-danger fw-semibold">Full</span>
                            @endif
                        </p>

                        {{-- Rent --}}
                        <p class="mb-2">
                            <strong class="price-tag">Rs {{ number_format($listing->rent) }}/mo</strong>
                        </p>

                        {{-- Facilities + Rating --}}
                        <p class="small mb-3 text-muted">
                            <span class="rating-star">★</span> {{ $listing->averageRating() }}
                            &nbsp;|&nbsp;
                            @if($listing->facilities['meals'] ?? false) 🍽 @endif
                            @if($listing->facilities['wifi'] ?? false) 📶 @endif
                            @if($listing->facilities['bathroom'] ?? false) 🚿 @endif
                        </p>

                        {{-- Actions --}}
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('owner.listings.edit', $listing) }}"
                               class="btn btn-outline-primary btn-sm flex-grow-1">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('owner.listings.destroy', $listing) }}" method="POST"
                                  onsubmit="return confirm('Delete this listing?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Delete listing">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $listings->links() }}</div>
@endif
@endsection