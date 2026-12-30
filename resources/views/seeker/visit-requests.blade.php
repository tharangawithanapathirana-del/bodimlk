@extends('layouts.app')
@section('title', 'My Visit Requests')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge mb-1" style="background:#FFF4E8;color:#E65C00;font-weight:600;">📅 Seeker Panel</span>
        <h2 class="fw-bold mb-0">My Visit Requests</h2>
    </div>
    <span class="badge" style="background:#FF6A00;color:#fff;font-size:.9rem;padding:.5em 1em;">
        Total: {{ $requests->total() }}
    </span>
</div>

@forelse($requests as $req)
    <div class="card p-3 p-md-4 mb-3">
        <div class="row g-3 align-items-center">
            {{-- Listing Photo --}}
            <div class="col-md-2 col-4">
                @if($req->listing->photos->first())
                    <img src="{{ asset('storage/'.$req->listing->photos->first()->path) }}"
                         class="img-fluid rounded-3 w-100" style="height:110px;object-fit:cover;">
                @else
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="height:110px;background:linear-gradient(135deg,#FFF4E8,#FFD54F);color:#E65C00;font-size:1.8rem;">
                        🏠
                    </div>
                @endif
            </div>

            {{-- Request Details --}}
            <div class="col-md-7 col-8">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <h5 class="fw-bold mb-0">{{ $req->listing->title }}</h5>
                    @php
                        $badgeStyle = [
                            'pending'  => 'background:#FFE082;color:#7A4B00;',
                            'accepted' => 'background:#DCFCE7;color:#166534;',
                            'rejected' => 'background:#FEE2E2;color:#991B1B;',
                        ][$req->status] ?? '';
                        $statusIcon = [
                            'pending'  => '⏳',
                            'accepted' => '✅',
                            'rejected' => '❌',
                        ][$req->status] ?? '';
                    @endphp
                    <span class="badge" style="{{ $badgeStyle }}">
                        {{ $statusIcon }} {{ ucfirst($req->status) }}
                    </span>
                </div>

                <p class="text-muted small mb-2">
                    🗓️ Visit date: <strong>{{ $req->visit_date->format('M d, Y') }}</strong>
                </p>

                @if($req->message)
                    <div class="p-2 px-3 rounded-3 small text-muted"
                         style="background:#FFF9F2;border-left:3px solid #FF6A00;">
                        "{{ $req->message }}"
                    </div>
                @endif
            </div>

            {{-- Action Button --}}
            <div class="col-md-3 text-md-end">
                <a href="{{ route('listings.show', $req->listing) }}"
                   class="btn btn-outline-primary btn-sm px-3">
                    View Listing →
                </a>
            </div>
        </div>
    </div>
@empty
    <div class="card p-5 text-center">
        <div class="fs-1 mb-2">📭</div>
        <h5 class="fw-bold mb-1">No visit requests yet</h5>
        <p class="text-muted mb-3">Find a boarding place and request a visit from its details page.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Search Boarding Places</a>
    </div>
@endforelse

<div class="mt-3">{{ $requests->links() }}</div>
@endsection