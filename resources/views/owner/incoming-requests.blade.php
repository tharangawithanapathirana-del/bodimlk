@extends('layouts.app')
@section('title', 'Incoming Requests')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge mb-1" style="background:#FFF4E8;color:#E65C00;font-weight:600;">📩 Owner Panel</span>
        <h2 class="fw-bold mb-0">Incoming Visit Requests</h2>
    </div>
    <span class="badge" style="background:#FF6A00;color:#fff;font-size:.9rem;padding:.5em 1em;">
        Total: {{ $requests->total() }}
    </span>
</div>

@forelse($requests as $req)
    <div class="card p-3 p-md-4 mb-3">
        <div class="row g-3 align-items-center">

            {{-- Seeker Avatar + Listing Photo --}}
            <div class="col-md-3 col-12 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                     style="width:48px;height:48px;background:linear-gradient(135deg,#FF6A00,#FFC107);color:#fff;font-size:1.1rem;">
                    {{ strtoupper(substr($req->seeker->name, 0, 1)) }}
                </div>

                @if($req->listing->photos && $req->listing->photos->first())
                    <img src="{{ asset('storage/'.$req->listing->photos->first()->path) }}"
                         class="rounded-3" style="width:85px;height:70px;object-fit:cover;">
                @else
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:85px;height:70px;background:linear-gradient(135deg,#FFF4E8,#FFD54F);color:#E65C00;font-size:1.5rem;">
                        🏠
                    </div>
                @endif
            </div>

            {{-- Request Details --}}
            <div class="col-md-6 col-12">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <h6 class="fw-bold mb-0">{{ $req->seeker->name }}</h6>
                    <span class="text-muted small">wants to visit</span>
                    <a href="{{ route('listings.show', $req->listing) }}"
                       class="fw-semibold text-decoration-none" style="color:#E65C00;">
                        {{ $req->listing->title }}
                    </a>
                </div>

                <p class="text-muted small mb-2">
                    🗓️ Visit date: <strong>{{ $req->visit_date->format('M d, Y') }}</strong>
                    @if($req->seeker->phone)
                        &nbsp;·&nbsp; 📞 {{ $req->seeker->phone }}
                    @endif
                </p>

                @if($req->message)
                    <div class="p-2 px-3 rounded-3 small text-muted"
                         style="background:#FFF9F2;border-left:3px solid #FF6A00;">
                        "{{ $req->message }}"
                    </div>
                @endif
            </div>

            {{-- Status / Actions --}}
            <div class="col-md-3 col-12 text-md-end">
                @if($req->status === 'pending')
                    <div class="d-flex justify-content-md-end gap-2">
                        <form action="{{ route('owner.requests.update', [$req, 'accepted']) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-primary btn-sm px-3">✓ Accept</button>
                        </form>
                        <form action="{{ route('owner.requests.update', [$req, 'rejected']) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline-danger btn-sm px-3">✕ Reject</button>
                        </form>
                    </div>
                @else
                    @php
                        $badgeStyle = [
                            'accepted' => 'background:#DCFCE7;color:#166534;',
                            'rejected' => 'background:#FEE2E2;color:#991B1B;',
                        ][$req->status] ?? '';
                        $statusIcon = [
                            'accepted' => '✅',
                            'rejected' => '❌',
                        ][$req->status] ?? '';
                    @endphp
                    <span class="badge" style="{{ $badgeStyle }}">
                        {{ $statusIcon }} {{ ucfirst($req->status) }}
                    </span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card p-5 text-center">
        <div class="fs-1 mb-2">📭</div>
        <h5 class="fw-bold mb-1">No incoming requests</h5>
        <p class="text-muted mb-0">When seekers request visits for your listings, they will appear here.</p>
    </div>
@endforelse

<div class="mt-3">{{ $requests->links() }}</div>
@endsection