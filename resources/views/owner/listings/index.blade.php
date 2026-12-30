@extends('layouts.app')
@section('title', 'My Listings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>My Listings</h2>
    <a href="{{ route('owner.listings.create') }}" class="btn btn-primary">+ Add Listing</a>
</div>

@if($listings->isEmpty())
    <div class="alert alert-info">No listings yet. Add your first one.</div>
@else
    <div class="row g-3">
        @foreach($listings as $listing)
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5>{{ $listing->title }}</h5>
                            @php
                                $badge = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$listing->status];
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ ucfirst($listing->status) }}</span>
                        </div>
                        <p class="mb-1">Rs {{ number_format($listing->rent) }}/mo</p>
                        <p class="text-muted small mb-2">
                            {{ $listing->free_places }} places · {{ $listing->room_type }}
                            @if($listing->isFull()) · <span class="text-danger">Full</span> @endif
                        </p>
                        <a href="{{ route('owner.listings.edit', $listing) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('owner.listings.destroy', $listing) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this listing?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{ $listings->links() }}
@endif
@endsection