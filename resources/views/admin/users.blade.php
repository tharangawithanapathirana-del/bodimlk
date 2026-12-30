@extends('layouts.app')
@section('title', 'Manage Users')

@section('content')
<h2 class="mb-3">Users ({{ $users->total() }})</h2>

<table class="table bg-white shadow-sm align-middle">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->phone }}</td>
                <td><span class="badge bg-secondary">{{ $u->role }}</span></td>
                <td>
                    <span class="badge bg-{{ $u->status === 'active' ? 'success' : 'danger' }}">
                        {{ $u->status }}
                    </span>
                </td>
                <td>
                    @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.toggle', $u) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-{{ $u->status === 'active' ? 'danger' : 'success' }}">
                                {{ $u->status === 'active' ? 'Suspend' : 'Reactivate' }}
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}
@endsection