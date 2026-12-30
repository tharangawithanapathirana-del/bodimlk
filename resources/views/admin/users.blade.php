@extends('layouts.app')
@section('admin_title', 'Manage Users')
@section('title', 'Manage Users')

@section('content')
@include('admin._nav')

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:#FFF4E8;">
                <tr>
                    <th class="ps-3">User</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                     style="width:38px;height:38px;background:linear-gradient(135deg,#FF6A00,#FFC107);color:#fff;font-size:.95rem;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $u->name }}</div>
                                    <small class="text-muted">{{ $u->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $u->phone ?: '—' }}</td>
                        <td>
                            @php
                                $roleStyle = [
                                    'seeker' => 'background:#FFF4E8;color:#E65C00;',
                                    'owner'  => 'background:#FFC107;color:#1F2937;',
                                    'admin'  => 'background:#FF6A00;color:#fff;',
                                ][$u->role] ?? 'background:#eee;color:#333;';
                            @endphp
                            <span class="badge" style="{{ $roleStyle }}">{{ ucfirst($u->role) }}</span>
                        </td>
                        <td>
                            @if($u->status === 'active')
                                <span class="badge" style="background:#DCFCE7;color:#166534;">● Active</span>
                            @else
                                <span class="badge bg-danger">● Suspended</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle', $u) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm {{ $u->status === 'active' ? 'btn-outline-danger' : 'btn-primary' }}">
                                        {{ $u->status === 'active' ? 'Suspend' : 'Reactivate' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">You</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection