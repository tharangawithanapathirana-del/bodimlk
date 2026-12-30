@extends('layouts.app')
@section('admin_title', 'Pending Approvals')
@section('title', 'Pending Approvals')

@section('content')
@include('admin._nav')

@forelse($pending as $listing)
    <div class="card p-3 p-md-4 mb-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                @if($listing->photos->first())
                    <img src="{{ asset('storage/'.$listing->photos->first()->path) }}"
                         class="img-fluid rounded-3 w-100" style="height:170px;object-fit:cover;">
                @else
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="height:170px;background:linear-gradient(135deg,#FFF4E8,#FFD54F);color:#E65C00;font-size:2rem;">
                        🏠
                    </div>
                @endif
            </div>

            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <h5 class="fw-bold mb-0">{{ $listing->title }}</h5>
                    <span class="badge bg-warning">Pending</span>
                </div>

                <p class="text-muted small mb-2">
                    👤 {{ $listing->owner->name }} · 📞 {{ $listing->owner->phone }}
                </p>

                <p class="mb-2">
                    <strong class="price-tag">Rs {{ number_format($listing->rent) }}/mo</strong>
                    <span class="text-muted small ms-2">
                        {{ ucfirst($listing->room_type) }} · {{ ucfirst($listing->gender) }} · {{ $listing->free_places }} free
                    </span>
                </p>

                <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($listing->description, 140) }}</p>
            </div>

            <div class="col-md-3 d-flex flex-column gap-2">
                <form action="{{ route('admin.approve', $listing) }}" method="POST">
                    @csrf
                    <button class="btn btn-primary w-100">✓ Approve</button>
                </form>
                <form action="{{ route('admin.reject', $listing) }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger w-100">✕ Reject</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="card p-5 text-center">
        <div class="fs-1 mb-2">🎉</div>
        <h5 class="fw-bold mb-1">All caught up!</h5>
        <p class="text-muted mb-0">There are no pending listings to review right now.</p>
    </div>
@endforelse

<div class="mt-3">{{ $pending->links() }}</div>
@endsection