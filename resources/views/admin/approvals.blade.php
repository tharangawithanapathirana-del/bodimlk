@extends('layouts.app')
@section('title', 'Pending Approvals')

@section('content')
<h2>Pending Approvals ({{ $pending->total() }})</h2>

@forelse($pending as $listing)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    @if($listing->photos->first())
                        <img src="{{ asset('storage/'.$listing->photos->first()->path) }}"
                             class="img-fluid rounded" style="height:150px;object-fit:cover;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:150px;">
                            <span class="text-muted">No photo</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <h5>{{ $listing->title }}</h5>
                    <p class="mb-1">{{ $listing->owner->name }} · {{ $listing->owner->phone }}</p>
                    <p class="mb-1">Rs {{ number_format($listing->rent) }}/mo · {{ $listing->room_type }} · {{ $listing->gender }}</p>
                    <p class="text-muted small">{{ \Illuminate\Support\Str::limit($listing->description, 150) }}</p>
                </div>
                <div class="col-md-3 d-flex flex-column gap-2">
                    <form action="{{ route('admin.approve', $listing) }}" method="POST">
                        @csrf <button class="btn btn-success w-100">Approve</button>
                    </form>
                    <form action="{{ route('admin.reject', $listing) }}" method="POST">
                        @csrf <button class="btn btn-danger w-100">Reject</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-success">All caught up. No pending listings.</div>
@endforelse

{{ $pending->links() }}
@endsection