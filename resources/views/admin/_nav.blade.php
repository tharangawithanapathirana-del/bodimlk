{{-- Admin Sub Navigation --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <span class="badge mb-1" style="background:#FFF4E8;color:#E65C00;font-weight:600;">🛡️ Admin Panel</span>
        <h2 class="fw-bold mb-0">@yield('admin_title', 'Admin Dashboard')</h2>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-sm {{ request()->routeIs('admin.dashboard') ? 'btn-primary' : 'btn-outline-primary' }}">
             Dashboard
        </a>
        <a href="{{ route('admin.approvals') }}"
           class="btn btn-sm {{ request()->routeIs('admin.approvals') ? 'btn-primary' : 'btn-outline-primary' }}">
             Approvals
        </a>
        <a href="{{ route('admin.users') }}"
           class="btn btn-sm {{ request()->routeIs('admin.users') ? 'btn-primary' : 'btn-outline-primary' }}">
             Users
        </a>
        <a href="{{ route('admin.reports') }}"
           class="btn btn-sm {{ request()->routeIs('admin.reports') ? 'btn-primary' : 'btn-outline-primary' }}">
             Reports
        </a>
    </div>
</div>