@extends('layouts.app')
@section('title', 'Incoming Requests')

@section('content')
<h2 class="mb-3">Incoming Visit Requests</h2>

@forelse($requests as $req)
    <div class="card shadow-sm mb-2">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $req->seeker->name }}</strong> wants to visit<br>
                <em>{{ $req->listing->title }}</em><br>
                <small class="text-muted">{{ $req->visit_date->format('Y-m-d') }}
                    @if($req->message) — "{{ $req->message }}" @endif
                </small>
            </div>
            <div>
                @if($req->status === 'pending')
                    <form action="{{ route('owner.requests.update', [$req, 'accepted']) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-success">Accept</button>
                    </form>
                    <form action="{{ route('owner.requests.update', [$req, 'rejected']) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-danger">Reject</button>
                    </form>
                @else
                    @php
                        $c = ['accepted' => 'success', 'rejected' => 'danger'][$req->status];
                    @endphp
                    <span class="badge bg-{{ $c }}">{{ ucfirst($req->status) }}</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">No incoming requests.</div>
@endforelse

{{ $requests->links() }}
@endsection