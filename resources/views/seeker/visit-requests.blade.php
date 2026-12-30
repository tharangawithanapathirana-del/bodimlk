@extends('layouts.app')
@section('title', 'My Visit Requests')

@section('content')
<h2 class="mb-3">My Visit Requests</h2>

@forelse($requests as $req)
    <div class="card shadow-sm mb-2">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $req->listing->title }}</strong><br>
                <small class="text-muted">Visit date: {{ $req->visit_date->format('Y-m-d') }}</small><br>
                @if($req->message)
                    <small class="text-muted">"{{ $req->message }}"</small>
                @endif
            </div>
            <div class="text-end">
                @php
                    $c = ['pending' => 'warning', 'accepted' => 'success', 'rejected' => 'danger'][$req->status];
                @endphp
                <span class="badge bg-{{ $c }}">{{ ucfirst($req->status) }}</span><br>
                <a href="{{ route('listings.show', $req->listing) }}" class="btn btn-sm btn-outline-primary mt-2">View listing</a>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">No visit requests yet.</div>
@endforelse

{{ $requests->links() }}
@endsection