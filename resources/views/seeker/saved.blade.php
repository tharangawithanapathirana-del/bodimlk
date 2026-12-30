@extends('layouts.app')
@section('title', 'Saved Listings')

@section('content')
<h2 class="mb-3">Saved Listings ({{ $saved->count() }})</h2>

@if($compare->count() > 0)
    <h5>Compare (up to 3)</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Feature</th>
                    @foreach($compare as $l)
                        <th>{{ $l->title }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Rent</th>
                    @foreach($compare as $l)<td>Rs {{ number_format($l->rent) }}</td>@endforeach
                </tr>
                <tr>
                    <th>Room type</th>
                    @foreach($compare as $l)<td>{{ ucfirst($l->room_type) }}</td>@endforeach
                </tr>
                <tr>
                    <th>Gender</th>
                    @foreach($compare as $l)<td>{{ ucfirst($l->gender) }}</td>@endforeach
                </tr>
                <tr>
                    <th>Meals</th>
                    @foreach($compare as $l)<td>{{ ($l->facilities['meals'] ?? false) ? '✓' : '✗' }}</td>@endforeach
                </tr>
                <tr>
                    <th>Wi-Fi</th>
                    @foreach($compare as $l)<td>{{ ($l->facilities['wifi'] ?? false) ? '✓' : '✗' }}</td>@endforeach
                </tr>
                <tr>
                    <th>Bathroom</th>
                    @foreach($compare as $l)<td>{{ ($l->facilities['bathroom'] ?? false) ? '✓' : '✗' }}</td>@endforeach
                </tr>
                <tr>
                    <th>Rating</th>
                    @foreach($compare as $l)<td>★ {{ $l->averageRating() }}</td>@endforeach
                </tr>
            </tbody>
        </table>
    </div>
@endif

<div class="row g-3">
    @forelse($saved as $listing)
        <div class="col-md-4">
            <div class="card shadow-sm">
                @if($listing->photos->first())
                    <img src="{{ asset('storage/'.$listing->photos->first()->path) }}"
                         class="card-img-top" style="height:150px;object-fit:cover;">
                @endif
                <div class="card-body">
                    <h6>{{ $listing->title }}</h6>
                    <p class="mb-2">Rs {{ number_format($listing->rent) }}/mo</p>
                    <a href="{{ route('listings.show', $listing) }}" class="btn btn-sm btn-outline-primary">View</a>
                    <form action="{{ route('saved.toggle', $listing) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Remove</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">No saved listings yet.</div></div>
    @endforelse
</div>
@endsection