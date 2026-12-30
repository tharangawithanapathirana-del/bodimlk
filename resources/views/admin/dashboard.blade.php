@extends('layouts.app')
@section('admin_title', 'Admin Dashboard')
@section('title', 'Admin Dashboard')

@section('content')
@include('admin._nav')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100 border-0" style="background:linear-gradient(135deg,#FF6A00,#FF8E3C);color:#fff;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">{{ $counts['users'] }}</h3>
                    <small style="opacity:.9;">Total Users</small>
                </div>
                <div class="fs-1" style="opacity:.85;">👥</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100 border-0" style="background:linear-gradient(135deg,#FFC107,#FFD54F);color:#1F2937;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">{{ $counts['listings'] }}</h3>
                    <small>Total Listings</small>
                </div>
                <div class="fs-1" style="opacity:.85;">🏠</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0" style="color:#E65C00;">{{ $counts['pending'] }}</h3>
                    <small class="text-muted">Pending Approvals</small>
                </div>
                <div class="fs-1" style="color:#FFC107;">📋</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0 text-danger">{{ $counts['open_reports'] }}</h3>
                    <small class="text-muted">Open Reports</small>
                </div>
                <div class="fs-1">🚩</div>
            </div>
        </div>
    </div>
</div>

{{-- Extra summary pill --}}
<div class="card p-3 mb-4 d-flex flex-row align-items-center justify-content-between flex-wrap gap-2">
    <div>
        <strong>📅 Visit Requests:</strong>
        <span class="badge bg-warning ms-1">{{ $counts['requests'] }}</span>
        <span class="text-muted small ms-2">Total visit requests sent by seekers</span>
    </div>
    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary">View Site ↗</a>
</div>

{{-- Quick Management Cards --}}
<div class="row g-3">
    <div class="col-md-4">
        <a href="{{ route('admin.approvals') }}" class="text-decoration-none">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#FFF4E8;font-size:1.4rem;">📋</div>
                    <span class="badge bg-warning">{{ $counts['pending'] }} pending</span>
                </div>
                <h5 class="fw-bold text-dark mb-1">Listing Approvals</h5>
                <p class="text-muted small mb-0">Review new or edited listings and approve or reject them.</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.users') }}" class="text-decoration-none">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#FFF4E8;font-size:1.4rem;">👥</div>
                    <span class="badge" style="background:#FF6A00;color:#fff;">{{ $counts['users'] }} users</span>
                </div>
                <h5 class="fw-bold text-dark mb-1">Manage Users</h5>
                <p class="text-muted small mb-0">View seekers, owners and admins. Suspend or reactivate accounts.</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.reports') }}" class="text-decoration-none">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#FEE2E2;font-size:1.4rem;">🚩</div>
                    <span class="badge bg-danger">{{ $counts['open_reports'] }} open</span>
                </div>
                <h5 class="fw-bold text-dark mb-1">Reports</h5>
                <p class="text-muted small mb-0">Review reported listings and dismiss or remove them.</p>
            </div>
        </a>
    </div>
</div>
@endsection