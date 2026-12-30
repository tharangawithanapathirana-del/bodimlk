@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<h2 class="mb-3">Reports ({{ $reports->total() }})</h2>

@forelse($reports as $r)
    <div class="card shadow-sm mb-2">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $r->reporter->name }}</strong> reported
                <em>{{ $r->listing?->title ?? 'deleted listing' }}</em><br>
                <small class="text-muted">{{ $r->reason }}</small>
            </div>
            <div class="text-end">
                @if($r->status === 'open')
                    <form action="{{ route('admin.reports.resolve', [$r, 'dismiss']) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary">Dismiss</button>
                    </form>
                    <form action="{{ route('admin.reports.resolve', [$r, 'remove']) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Remove this listing completely?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-danger">Remove listing</button>
                    </form>
                @else
                    <span class="badge bg-success">Resolved</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">No reports.</div>
@endforelse

{{ $reports->links() }}
@endsection