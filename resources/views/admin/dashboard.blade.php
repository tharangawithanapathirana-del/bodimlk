@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<h2 class="mb-3">Admin Dashboard</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-center shadow-sm"><div class="card-body">
            <h3>{{ $counts['users'] }}</h3>
            <p class="text-muted mb-0">Users</p>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center shadow-sm"><div class="card-body">
            <h3>{{ $counts['listings'] }}</h3>
            <p class="text-muted mb-0">Listings</p>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center shadow-sm"><div class="card-body">
            <h3>{{ $counts['pending'] }}</h3>
            <p class="text-muted mb-0">Pending approvals</p>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center shadow-sm"><div class="card-body">
            <h3>{{ $counts['open_reports'] }}</h3>
            <p class="text-muted mb-0">Open reports</p>
        </div></div>
    </div>
</div>

<div class="list-group shadow-sm">
    <a class="list-group-item list-group-item-action" href="{{ route('admin.approvals') }}">
        📋 Pending approvals ({{ $counts['pending'] }})
    </a>
    <a class="list-group-item list-group-item-action" href="{{ route('admin.users') }}">
        👥 Manage users ({{ $counts['users'] }})
    </a>
    <a class="list-group-item list-group-item-action" href="{{ route('admin.reports') }}">
        🚩 Reports ({{ $counts['open_reports'] }} open)
    </a>
</div>
@endsection