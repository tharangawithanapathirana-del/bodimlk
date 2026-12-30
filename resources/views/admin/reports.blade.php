@extends('layouts.app')
@section('admin_title', 'Reports')
@section('title', 'Reports')

@section('content')
@include('admin._nav')

@forelse($reports as $r)
    <div class="card p-3 p-md-4 mb-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <strong>{{ $r->reporter->name }}</strong>
                    <span class="text-muted small">reported</span>
                    @if($r->listing)
                        <a href="{{ route('listings.show', $r->listing) }}" class="fw-semibold text-decoration-none">
                            {{ $r->listing->title }}
                        </a>
                    @else
                        <span class="text-muted fst-italic">Deleted listing</span>
                    @endif
                    @if($r->status === 'open')
                        <span class="badge bg-warning">Open</span>
                    @else
                        <span class="badge" style="background:#DCFCE7;color:#166534;">Resolved</span>
                    @endif
                </div>
                <div class="p-2 px-3 rounded-3 small text-muted" style="background:#FFF9F2;border-left:3px solid #FF6A00;">
                    "{{ $r->reason }}"
                </div>
            </div>

            <div class="col-md-4 text-md-end">
                @if($r->status === 'open')
                    <form action="{{ route('admin.reports.resolve', [$r, 'dismiss']) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary">Dismiss</button>
                    </form>
                    <form action="{{ route('admin.reports.resolve', [$r, 'remove']) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Remove this listing completely?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-danger">Remove Listing</button>
                    </form>
                @else
                    <span class="text-muted small">No action needed</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card p-5 text-center">
        <div class="fs-1 mb-2">✨</div>
        <h5 class="fw-bold mb-1">No reports</h5>
        <p class="text-muted mb-0">Everything looks clean. No reported listings right now.</p>
    </div>
@endforelse

<div class="mt-3">{{ $reports->links() }}</div>
@endsection